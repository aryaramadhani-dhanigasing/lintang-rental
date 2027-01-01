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
        $query = Booking::with(['vehicle', 'busSchedule.route', 'payment'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('booking_type')) {
            $query->where('booking_type', $request->booking_type);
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

        return view('admin.bookings.index', compact('bookings'));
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

            $lockedBooking->update([
                'status'      => $validated['status'],
                'admin_notes' => $validated['admin_notes'] ?? $lockedBooking->admin_notes,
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

    public function destroy(Booking $booking)
    {
        $booking->loadMissing('payment');

        if (! $booking->canBeDeleted()) {
            return back()->with('error', 'Pesanan yang masih aktif atau sudah lunas tidak dapat dihapus.');
        }

        DB::transaction(function () use ($booking) {
            $lockedBooking = Booking::with('payment')->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            $proofImage = $lockedBooking->payment?->proof_image;
            if ($proofImage && Storage::disk('public')->exists($proofImage)) {
                Storage::disk('public')->delete($proofImage);
            }

            $lockedBooking->bookingSeats()->delete();
            $lockedBooking->payment()->delete();
            $lockedBooking->delete();
        });

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Riwayat pesanan yang gagal/dibatalkan berhasil dihapus permanen.');
    }
}
