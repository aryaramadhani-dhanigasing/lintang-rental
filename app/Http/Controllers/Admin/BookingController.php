<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $activeTab = $request->input('tab') === 'car' ? 'car' : 'bus';
        $bookingType = $activeTab === 'car' ? 'car_rental' : 'bus_ticket';

        $busCount = Booking::where('booking_type', 'bus_ticket')->count();
        $carCount = Booking::where('booking_type', 'car_rental')->count();

        $query = Booking::with(['vehicle', 'busSchedule.route', 'bookingSeats.busSeat', 'payment'])
            ->where('booking_type', $bookingType)
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'ilike', "%{$search}%")
                  ->orWhere('customer_name', 'ilike', "%{$search}%")
                  ->orWhere('customer_phone', 'ilike', "%{$search}%")
                  ->orWhere('customer_id_number', 'ilike', "%{$search}%");
            });
        }

        $bookings = $query->paginate(10)->withQueryString();

        return view('admin.bookings.index', compact('bookings', 'activeTab', 'busCount', 'carCount'));
    }

    public function show(Booking $booking)
    {
        $booking->load([
            'vehicle.category',
            'busSchedule.route',
            'busSchedule.vehicle',
            'bookingSeats.busSeat',
            'payment',
        ]);

        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status'         => 'required|in:pending,waiting_verification,paid,verified,confirmed,completed,rejected,cancelled',
            'payment_status' => 'nullable|in:unpaid,pending,pending_verification,waiting_verification,paid,verified,failed,rejected,expired',
            'admin_notes'    => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($booking, $validated) {
            $lockedBooking = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();

            $completedAt = $validated['status'] === 'completed'
                ? ($lockedBooking->completed_at ?? now())
                : null;

            $lockedBooking->update([
                'status'       => $validated['status'],
                'admin_notes'  => $validated['admin_notes'] ?? $lockedBooking->admin_notes,
                'completed_at' => $completedAt,
            ]);

            if ($lockedBooking->payment && ! empty($validated['payment_status'])) {
                $paymentData = [
                    'payment_status' => $validated['payment_status'],
                ];

                if (in_array($validated['payment_status'], ['paid', 'verified'], true) && is_null($lockedBooking->payment->paid_at)) {
                    $paymentData['paid_at'] = now();
                }

                $lockedBooking->payment->update($paymentData);
            }

            // Jika pesanan dibatalkan atau ditolak, bebaskan kursi bus agar bisa dipesan ulang
            if (in_array($validated['status'], ['cancelled', 'rejected'], true)) {
                $lockedBooking->bookingSeats()->delete();
            }
        });

        return back()->with('success', 'Status pesanan dan pembayaran berhasil diperbarui.');
    }

    public function destroy(Request $request, Booking $booking)
    {
        $booking->loadMissing('payment');

        if (! $booking->canBeDeleted()) {
            return back()->with('error', 'Pesanan yang masih aktif atau belum selesai tidak dapat dihapus.');
        }

        $fallbackTab = $booking->booking_type === 'car_rental' ? 'car' : 'bus';
        $activeTab = in_array($request->input('tab'), ['bus', 'car'], true)
            ? $request->input('tab')
            : $fallbackTab;

        DB::transaction(function () use ($booking) {
            $lockedBooking = Booking::with('payment')->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            $this->deleteBookingWithRelations($lockedBooking);
        });

        return redirect()
            ->route('admin.bookings.index', ['tab' => $activeTab])
            ->with('success', 'Riwayat pesanan berhasil dihapus permanen.');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'booking_ids'   => 'required|array|min:1',
            'booking_ids.*' => 'integer|exists:bookings,id',
            'tab'           => 'nullable|in:bus,car',
        ]);

        $deletedCount = DB::transaction(function () use ($validated) {
            $bookings = Booking::with('payment')
                ->whereIn('id', $validated['booking_ids'])
                ->lockForUpdate()
                ->get();

            $deletable = $bookings->filter(fn (Booking $item) => $item->canBeDeleted());

            foreach ($deletable as $item) {
                $this->deleteBookingWithRelations($item);
            }

            return $deletable->count();
        });

        if ($deletedCount === 0) {
            return back()->with('error', 'Tidak ada pesanan yang memenuhi kriteria penghapusan (hanya pesanan Selesai Total atau Gagal/Dibatalkan).');
        }

        return redirect()
            ->route('admin.bookings.index', ['tab' => $validated['tab'] ?? 'bus'])
            ->with('success', "{$deletedCount} transaksi berhasil dihapus permanen.");
    }

    private function deleteBookingWithRelations(Booking $lockedBooking): void
    {
        $proofImage = $lockedBooking->payment?->proof_image;
        if ($proofImage && Storage::disk('public')->exists($proofImage)) {
            Storage::disk('public')->delete($proofImage);
        }

        $lockedBooking->bookingSeats()->delete();
        $lockedBooking->payment()->delete();
        $lockedBooking->delete();
    }
}
