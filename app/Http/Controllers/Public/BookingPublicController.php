<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\BusSchedule;
use App\Models\BusSeat;
use App\Models\Payment;
use App\Models\Vehicle;
use App\Services\MidtransService;
use App\Services\RecaptchaService;
use App\Support\ServiceAreaValidator;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingPublicController extends Controller
{
    private const INACTIVE_BOOKING_STATUSES = ['cancelled', 'rejected'];
    private const FINAL_PAYMENT_STATUSES = ['paid', 'verified'];
    private const LOCKED_BOOKING_STATUSES = ['paid', 'verified', 'confirmed', 'completed', 'cancelled', 'rejected'];

    /**
     * Halaman form pemesanan sewa mobil harian (khusus area Surabaya & sekitarnya).
     */
    public function createCar(Vehicle $vehicle, RecaptchaService $recaptcha)
    {
        $vehicle->load('category');

        if ($vehicle->category?->type !== 'car' || $vehicle->status !== 'available') {
            abort(404, 'Unit mobil tidak tersedia untuk dipesan.');
        }

        $bookedRanges = Booking::where('booking_type', 'car_rental')
            ->where('vehicle_id', $vehicle->id)
            ->whereNotIn('status', self::INACTIVE_BOOKING_STATUSES)
            ->whereDate(DB::raw('COALESCE(end_date, start_date)'), '>=', today())
            ->orderBy('start_date')
            ->get(['start_date', 'end_date'])
            ->map(fn ($b) => [
                'start' => $b->start_date->format('Y-m-d'),
                'end' => ($b->end_date ?? $b->start_date)->format('Y-m-d'),
            ])
            ->values();

        return view('public.booking.car', [
            'vehicle' => $vehicle,
            'bookedRanges' => $bookedRanges,
            'captchaEnabled' => $recaptcha->isEnabled(),
            'recaptchaSiteKey' => $recaptcha->siteKey(),
            'mathChallenge' => $recaptcha->getMathChallenge('car'),
            'business' => config('services.business'),
        ]);
    }

    /**
     * Simpan pesanan sewa mobil dengan validasi area Surabaya, CAPTCHA, dan anti-bentrok jadwal.
     */
    public function storeCar(Request $request, Vehicle $vehicle, RecaptchaService $recaptcha)
    {
        $vehicle->load('category');

        if ($vehicle->category?->type !== 'car' || $vehicle->status !== 'available') {
            abort(404, 'Unit mobil tidak tersedia untuk dipesan.');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:120',
            'customer_id_number' => 'required|digits:16',
            'customer_phone' => 'required|string|min:9|max:20|regex:/^[0-9+\-\s]+$/',
            'customer_email' => 'nullable|email|max:150',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'handover_method' => 'required|in:garage_pickup,surabaya_delivery',
            'pickup_address' => 'required_if:handover_method,surabaya_delivery|nullable|string|max:500',
        ], [
            'customer_name.required' => 'Nama lengkap penyewa wajib diisi.',
            'customer_id_number.required' => 'NIK KTP wajib diisi.',
            'customer_id_number.digits' => 'NIK KTP harus terdiri dari tepat 16 digit angka.',
            'customer_phone.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'customer_phone.regex' => 'Format nomor WhatsApp tidak valid.',
            'start_date.after_or_equal' => 'Tanggal mulai sewa minimal hari ini.',
            'end_date.after_or_equal' => 'Tanggal selesai sewa tidak boleh lebih awal dari tanggal mulai.',
            'handover_method.required' => 'Silakan pilih metode serah terima unit.',
            'pickup_address.required_if' => 'Alamat lengkap antar-jemput wajib diisi untuk layanan antar-jemput area Surabaya.',
        ]);

        if ($validated['handover_method'] === 'surabaya_delivery') {
            if (! ServiceAreaValidator::isSurabayaPickupAddress((string) $validated['pickup_address'])) {
                return back()
                    ->withErrors(['pickup_address' => 'Layanan antar-jemput mobil hanya tersedia untuk wilayah Kota Surabaya (termasuk Waru, Terminal Purabaya, dan Bandara Juanda).'])
                    ->withInput();
            }
        }

        $captchaCheck = $recaptcha->verify($request, 'car');
        if (! $captchaCheck['passed']) {
            return back()
                ->withErrors(['captcha' => $captchaCheck['message']])
                ->withInput();
        }

        $startDate = Carbon::parse($validated['start_date'])->startOfDay();
        $endDate = Carbon::parse($validated['end_date'])->startOfDay();
        $totalDays = (int) $startDate->diffInDays($endDate) + 1;

        try {
            $booking = DB::transaction(function () use ($vehicle, $validated, $startDate, $endDate, $totalDays) {
                $lockedVehicle = Vehicle::whereKey($vehicle->id)->lockForUpdate()->firstOrFail();

                if ($lockedVehicle->status !== 'available') {
                    throw ValidationException::withMessages([
                        'start_date' => 'Maaf, unit mobil ini sedang tidak tersedia untuk disewa.',
                    ]);
                }

                $hasConflict = Booking::where('booking_type', 'car_rental')
                    ->where('vehicle_id', $lockedVehicle->id)
                    ->whereNotIn('status', self::INACTIVE_BOOKING_STATUSES)
                    ->whereDate('start_date', '<=', $endDate->toDateString())
                    ->whereDate(DB::raw('COALESCE(end_date, start_date)'), '>=', $startDate->toDateString())
                    ->lockForUpdate()
                    ->exists();

                if ($hasConflict) {
                    throw ValidationException::withMessages([
                        'start_date' => 'Maaf, unit mobil ini sudah dipesan pada rentang tanggal tersebut. Silakan pilih tanggal lain.',
                    ]);
                }

                $totalPrice = $totalDays * (float) $lockedVehicle->price_per_day;
                $pickupAddress = $validated['handover_method'] === 'garage_pickup'
                    ? 'Ambil di Garasi Pusat — ' . config('services.business.pool_address')
                    : trim((string) $validated['pickup_address']);

                $booking = Booking::create([
                    'booking_code' => $this->generateUniqueBookingCode(),
                    'booking_type' => 'car_rental',
                    'vehicle_id' => $lockedVehicle->id,
                    'bus_schedule_id' => null,
                    'customer_name' => trim($validated['customer_name']),
                    'customer_id_number' => $validated['customer_id_number'],
                    'customer_phone' => trim($validated['customer_phone']),
                    'customer_email' => filled($validated['customer_email'] ?? null) ? trim($validated['customer_email']) : null,
                    'handover_method' => $validated['handover_method'],
                    'pickup_address' => $pickupAddress,
                    'start_date' => $startDate->toDateString(),
                    'end_date' => $endDate->toDateString(),
                    'total_days' => $totalDays,
                    'total_price' => $totalPrice,
                    'status' => 'pending',
                ]);

                Payment::create([
                    'booking_id' => $booking->id,
                    'payment_method' => 'manual_transfer',
                    'amount' => $totalPrice,
                    'payment_status' => 'pending',
                ]);

                return $booking;
            });
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        return redirect()
            ->route('booking.checkout', $booking->booking_code)
            ->with('success', 'Pesanan sewa mobil berhasil dibuat. Silakan selesaikan pembayaran.');
    }

    /**
     * Halaman pemilihan kursi 2-2 dan peta rute Leaflet + OSRM (khusus koridor Pulau Jawa).
     */
    public function createBus(BusSchedule $busSchedule, RecaptchaService $recaptcha)
    {
        $busSchedule->load(['route', 'vehicle.category', 'vehicle.seats']);

        if ($busSchedule->status !== 'scheduled') {
            abort(404, 'Jadwal bus ini sudah tidak tersedia untuk pemesanan.');
        }

        $route = $busSchedule->route;
        $isJavaRoute = $route
            && ServiceAreaValidator::isTextInJavaCorridor($route->origin)
            && ServiceAreaValidator::isTextInJavaCorridor($route->destination)
            && ServiceAreaValidator::isCoordinateInJavaCorridor($route->origin_lat, $route->origin_lng)
            && ServiceAreaValidator::isCoordinateInJavaCorridor($route->destination_lat, $route->destination_lng);

        $seats = $busSchedule->vehicle
            ? $busSchedule->vehicle->seats()->orderBy('row')->orderBy('column')->get()
            : collect();

        $occupiedSeatIds = BookingSeat::where('bus_schedule_id', $busSchedule->id)
            ->whereHas('booking', fn ($q) => $q->whereNotIn('status', self::INACTIVE_BOOKING_STATUSES))
            ->pluck('bus_seat_id')
            ->all();

        return view('public.booking.bus', [
            'busSchedule' => $busSchedule,
            'seats' => $seats,
            'occupiedSeatIds' => $occupiedSeatIds,
            'isJavaRoute' => $isJavaRoute,
            'captchaEnabled' => $recaptcha->isEnabled(),
            'recaptchaSiteKey' => $recaptcha->siteKey(),
            'mathChallenge' => $recaptcha->getMathChallenge('bus'),
            'business' => config('services.business'),
        ]);
    }

    /**
     * Simpan pesanan tiket bus dengan validasi koridor Pulau Jawa, CAPTCHA, dan anti-double-booking kursi.
     */
    public function storeBus(Request $request, BusSchedule $busSchedule, RecaptchaService $recaptcha)
    {
        $busSchedule->load(['route', 'vehicle']);

        if ($busSchedule->status !== 'scheduled') {
            return back()->withErrors(['seat_ids' => 'Jadwal keberangkatan bus ini sudah tidak tersedia.'])->withInput();
        }

        $route = $busSchedule->route;
        if (
            ! $route
            || ! ServiceAreaValidator::isTextInJavaCorridor($route->origin)
            || ! ServiceAreaValidator::isTextInJavaCorridor($route->destination)
            || ! ServiceAreaValidator::isCoordinateInJavaCorridor($route->origin_lat, $route->origin_lng)
            || ! ServiceAreaValidator::isCoordinateInJavaCorridor($route->destination_lat, $route->destination_lng)
        ) {
            return back()
                ->withErrors(['route' => 'Layanan bus PO Lintang-Rental hanya melayani rute antar-kota di wilayah Pulau Jawa.'])
                ->withInput();
        }

        $validated = $request->validate([
            'seat_ids' => 'required|array|min:1|max:6',
            'seat_ids.*' => 'integer|distinct|exists:bus_seats,id',
            'customer_name' => 'required|string|max:120',
            'customer_id_number' => 'required|digits:16',
            'customer_phone' => 'required|string|min:9|max:20|regex:/^[0-9+\-\s]+$/',
            'customer_email' => 'nullable|email|max:150',
            'pickup_address' => 'nullable|string|max:255',
            'passenger_names' => 'nullable|array',
            'passenger_names.*' => 'nullable|string|max:120',
        ], [
            'seat_ids.required' => 'Silakan pilih minimal 1 kursi bus terlebih dahulu.',
            'seat_ids.min' => 'Silakan pilih minimal 1 kursi bus terlebih dahulu.',
            'seat_ids.max' => 'Maksimal pemesanan 6 kursi dalam satu transaksi.',
            'customer_name.required' => 'Nama lengkap pemesan wajib diisi.',
            'customer_id_number.required' => 'NIK KTP wajib diisi.',
            'customer_id_number.digits' => 'NIK KTP harus terdiri dari tepat 16 digit angka.',
            'customer_phone.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'customer_phone.regex' => 'Format nomor WhatsApp tidak valid.',
        ]);

        $captchaCheck = $recaptcha->verify($request, 'bus');
        if (! $captchaCheck['passed']) {
            return back()
                ->withErrors(['captcha' => $captchaCheck['message']])
                ->withInput();
        }

        $seatIds = array_map('intval', $validated['seat_ids']);
        $passengerNames = $validated['passenger_names'] ?? [];

        try {
            $booking = DB::transaction(function () use ($busSchedule, $validated, $seatIds, $passengerNames) {
                $lockedSchedule = BusSchedule::with('route')
                    ->whereKey($busSchedule->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedSchedule->status !== 'scheduled') {
                    throw ValidationException::withMessages([
                        'seat_ids' => 'Jadwal keberangkatan bus ini sudah tidak aktif.',
                    ]);
                }

                // Pastikan seluruh kursi yang dipilih memang milik armada bus pada jadwal ini
                $validSeatsCount = BusSeat::where('vehicle_id', $lockedSchedule->vehicle_id)
                    ->whereIn('id', $seatIds)
                    ->count();

                if ($validSeatsCount !== count($seatIds)) {
                    throw ValidationException::withMessages([
                        'seat_ids' => 'Nomor kursi tidak valid untuk armada bus pada jadwal ini.',
                    ]);
                }

                // Pessimistic locking: pastikan kursi belum terisi pada jadwal yang sama
                $takenSeats = BookingSeat::where('bus_schedule_id', $lockedSchedule->id)
                    ->whereIn('bus_seat_id', $seatIds)
                    ->lockForUpdate()
                    ->exists();

                if ($takenSeats) {
                    throw ValidationException::withMessages([
                        'seat_ids' => 'Maaf, salah satu kursi yang Anda pilih baru saja dipesan penumpang lain. Silakan pilih kursi lain.',
                    ]);
                }

                $seatCount = count($seatIds);
                $totalPrice = $seatCount * (float) $lockedSchedule->price_per_seat;
                $boardingPoint = filled($validated['pickup_address'] ?? null)
                    ? trim((string) $validated['pickup_address'])
                    : ($lockedSchedule->route?->origin ?? null);

                $booking = Booking::create([
                    'booking_code' => $this->generateUniqueBookingCode(),
                    'booking_type' => 'bus_ticket',
                    'vehicle_id' => $lockedSchedule->vehicle_id,
                    'bus_schedule_id' => $lockedSchedule->id,
                    'customer_name' => trim($validated['customer_name']),
                    'customer_id_number' => $validated['customer_id_number'],
                    'customer_phone' => trim($validated['customer_phone']),
                    'customer_email' => filled($validated['customer_email'] ?? null) ? trim($validated['customer_email']) : null,
                    'pickup_address' => $boardingPoint,
                    'start_date' => $lockedSchedule->departure_date->toDateString(),
                    'end_date' => null,
                    'total_days' => $seatCount,
                    'total_price' => $totalPrice,
                    'status' => 'pending',
                ]);

                $seatRows = [];
                $now = now();
                foreach ($seatIds as $seatId) {
                    $seatRows[] = [
                        'booking_id' => $booking->id,
                        'bus_schedule_id' => $lockedSchedule->id,
                        'bus_seat_id' => $seatId,
                        'passenger_name' => filled($passengerNames[$seatId] ?? null)
                            ? trim((string) $passengerNames[$seatId])
                            : trim($validated['customer_name']),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
                BookingSeat::insert($seatRows);

                Payment::create([
                    'booking_id' => $booking->id,
                    'payment_method' => 'manual_transfer',
                    'amount' => $totalPrice,
                    'payment_status' => 'pending',
                ]);

                return $booking;
            });
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (QueryException $e) {
            // Tangkap pelanggaran unique constraint PostgreSQL (23505) untuk race condition kursi
            if ($e->getCode() === '23505') {
                return back()
                    ->withErrors(['seat_ids' => 'Kursi tersebut baru saja dipesan oleh pelanggan lain. Silakan pilih nomor kursi yang tersedia.'])
                    ->withInput();
            }

            throw $e;
        }

        return redirect()
            ->route('booking.checkout', $booking->booking_code)
            ->with('success', 'Kursi bus berhasil diamankan. Silakan selesaikan pembayaran.');
    }

    /**
     * Halaman checkout & dual payment (Midtrans Snap Sandbox + Transfer Manual).
     */
    public function checkout(string $bookingCode, MidtransService $midtrans)
    {
        $booking = Booking::with([
            'vehicle.category',
            'busSchedule.route',
            'busSchedule.vehicle',
            'bookingSeats.busSeat',
            'payment',
        ])
            ->where('booking_code', strtoupper(trim($bookingCode)))
            ->firstOrFail();

        return view('public.booking.checkout', [
            'booking' => $booking,
            'bankAccounts' => config('services.bank_accounts', []),
            'business' => config('services.business', []),
            'midtransConfigured' => $midtrans->isConfigured(),
            'midtransClientKey' => $midtrans->clientKey(),
            'midtransSnapJsUrl' => $midtrans->snapJsUrl(),
        ]);
    }

    /**
     * Endpoint JSON untuk membuat atau mengambil Midtrans Snap Token dari backend.
     */
    public function createMidtransToken(Request $request, string $bookingCode, MidtransService $midtrans): JsonResponse
    {
        $booking = Booking::with(['vehicle', 'busSchedule.route', 'payment'])
            ->where('booking_code', strtoupper(trim($bookingCode)))
            ->firstOrFail();

        if (in_array($booking->status, self::LOCKED_BOOKING_STATUSES, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan ini sudah diproses atau tidak dapat dibayar lagi.',
            ], 422);
        }

        $payment = $booking->payment ?? Payment::create([
            'booking_id' => $booking->id,
            'payment_method' => 'midtrans',
            'amount' => $booking->total_price,
            'payment_status' => 'pending',
        ]);

        if (in_array($payment->payment_status, self::FINAL_PAYMENT_STATUSES, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Pembayaran untuk pesanan ini sudah lunas.',
            ], 422);
        }

        $forceNew = $request->boolean('refresh')
            || in_array($payment->payment_status, ['expired', 'failed', 'rejected'], true);

        $result = $midtrans->createSnapToken($booking, $payment, $forceNew);

        if (! $result['success']) {
            return response()->json($result, $midtrans->isConfigured() ? 502 : 503);
        }

        return response()->json($result);
    }

    /**
     * Verifikasi status transaksi langsung ke Core API Midtrans (server-side).
     * Status pesanan hanya berubah menjadi 'paid' setelah dikonfirmasi oleh server Midtrans.
     */
    public function verifyMidtransStatus(string $bookingCode, MidtransService $midtrans): JsonResponse
    {
        $booking = Booking::with('payment')
            ->where('booking_code', strtoupper(trim($bookingCode)))
            ->firstOrFail();

        $payment = $booking->payment;

        if (! $payment || blank($payment->midtrans_order_id)) {
            return response()->json([
                'success' => false,
                'message' => 'Belum ada transaksi Midtrans yang terdaftar untuk pesanan ini.',
            ], 422);
        }

        $check = $midtrans->checkTransactionStatus($payment->midtrans_order_id);

        if (! $check['success']) {
            return response()->json($check, 502);
        }

        $expectedAmount = (int) round((float) $booking->total_price);
        if (isset($check['gross_amount']) && (int) round((float) $check['gross_amount']) !== $expectedAmount) {
            return response()->json([
                'success' => false,
                'message' => 'Nominal pembayaran Midtrans tidak sesuai dengan total tagihan pesanan.',
            ], 422);
        }

        $mappedStatus = $check['mapped_status'];

        DB::transaction(function () use ($booking, $payment, $mappedStatus, $check) {
            $lockedBooking = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
            $lockedPayment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();

            $paymentUpdate = [
                'midtrans_transaction_type' => $check['payment_type'] ?? $lockedPayment->midtrans_transaction_type,
            ];

            if (! in_array($lockedPayment->payment_status, self::FINAL_PAYMENT_STATUSES, true)) {
                $paymentUpdate['payment_status'] = $mappedStatus;
                if ($mappedStatus === 'paid' && is_null($lockedPayment->paid_at)) {
                    $paymentUpdate['paid_at'] = now();
                }
            }

            $lockedPayment->update($paymentUpdate);

            if ($mappedStatus === 'paid' && ! in_array($lockedBooking->status, ['verified', 'confirmed', 'completed'], true)) {
                $lockedBooking->update(['status' => 'paid']);
            } elseif ($mappedStatus === 'waiting_verification' && $lockedBooking->status === 'pending') {
                $lockedBooking->update(['status' => 'waiting_verification']);
            }
        });

        $booking->refresh()->load('payment');

        return response()->json([
            'success' => true,
            'transaction_status' => $check['transaction_status'],
            'payment_status' => $booking->payment->payment_status,
            'booking_status' => $booking->status,
            'paid_at' => $booking->payment->paid_at?->toIso8601String(),
        ]);
    }

    /**
     * Unggah bukti transfer bank manual ke disk 'public' dan ubah status menjadi waiting_verification.
     */
    public function uploadManualProof(Request $request, string $bookingCode)
    {
        $booking = Booking::with('payment')
            ->where('booking_code', strtoupper(trim($bookingCode)))
            ->firstOrFail();

        if (in_array($booking->status, self::LOCKED_BOOKING_STATUSES, true)) {
            return back()->with('error', 'Pesanan ini sudah lunas atau tidak dapat diubah lagi.');
        }

        $validated = $request->validate([
            'proof_image' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'proof_image.required' => 'Silakan pilih file bukti transfer terlebih dahulu.',
            'proof_image.mimes' => 'Format file bukti transfer harus JPG, JPEG, PNG, atau PDF.',
            'proof_image.max' => 'Ukuran file bukti transfer maksimal 2 MB.',
        ]);

        $newPath = $validated['proof_image']->store('payment-proofs', 'public');

        DB::transaction(function () use ($booking, $newPath) {
            $lockedBooking = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
            $payment = Payment::where('booking_id', $lockedBooking->id)->lockForUpdate()->first();

            if ($payment && $payment->proof_image && Storage::disk('public')->exists($payment->proof_image)) {
                Storage::disk('public')->delete($payment->proof_image);
            }

            if ($payment) {
                $payment->update([
                    'payment_method' => 'manual_transfer',
                    'payment_status' => 'waiting_verification',
                    'proof_image' => $newPath,
                ]);
            } else {
                Payment::create([
                    'booking_id' => $lockedBooking->id,
                    'payment_method' => 'manual_transfer',
                    'amount' => $lockedBooking->total_price,
                    'payment_status' => 'waiting_verification',
                    'proof_image' => $newPath,
                ]);
            }

            $lockedBooking->update([
                'status' => 'waiting_verification',
            ]);
        });

        return redirect()
            ->route('booking.checkout', $booking->booking_code)
            ->with('success', 'Bukti transfer berhasil diunggah. Pesanan Anda sedang menunggu verifikasi admin.');
    }

    /**
     * Lacak pesanan & E-Ticket dengan verifikasi ketat Kode Booking + No. WhatsApp atau NIK.
     */
    public function track(Request $request)
    {
        $bookingCode = strtoupper(trim((string) $request->query('booking_code', '')));
        $verifier = trim((string) (
            $request->query('verification')
            ?? $request->query('identifier')
            ?? $request->query('customer_phone')
            ?? $request->query('customer_nik')
            ?? ''
        ));

        $searched = $bookingCode !== '' || $verifier !== '';
        $booking = null;
        $validationError = null;
        $notFound = false;

        if ($searched) {
            if ($bookingCode === '' || $verifier === '') {
                $validationError = 'Harap masukkan Kode Booking sekaligus Nomor WhatsApp atau NIK KTP pemesan untuk menjaga privasi data.';
            } else {
                $candidate = Booking::with([
                    'vehicle.category',
                    'busSchedule.route',
                    'busSchedule.vehicle',
                    'bookingSeats.busSeat',
                    'payment',
                ])
                    ->where('booking_code', $bookingCode)
                    ->first();

                if ($candidate) {
                    $inputPhone = ServiceAreaValidator::normalizePhone($verifier);
                    $storedPhone = ServiceAreaValidator::normalizePhone((string) $candidate->customer_phone);
                    $inputNik = preg_replace('/[^0-9]/', '', $verifier) ?? '';
                    $storedNik = (string) ($candidate->customer_id_number ?? '');

                    $phoneMatched = $inputPhone !== '' && $storedPhone !== '' && hash_equals($storedPhone, $inputPhone);
                    $nikMatched = $inputNik !== '' && strlen($inputNik) === 16 && $storedNik !== '' && hash_equals($storedNik, $inputNik);

                    if ($phoneMatched || $nikMatched) {
                        $booking = $candidate;
                    } else {
                        $notFound = true;
                    }
                } else {
                    $notFound = true;
                }
            }
        }

        return view('public.booking.track', [
            'booking' => $booking,
            'bookingCode' => $bookingCode,
            'verifier' => $verifier,
            'searched' => $searched,
            'notFound' => $notFound,
            'validationError' => $validationError,
            'business' => config('services.business', []),
        ]);
    }

    private function generateUniqueBookingCode(): string
    {
        do {
            $code = 'LR-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (Booking::where('booking_code', $code)->exists());

        return $code;
    }
}
