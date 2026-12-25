<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
                  ->orWhere('customer_phone', 'ilike', "%{$search}%");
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
            'status'         => 'required|in:pending,paid,confirmed,completed,cancelled',
            'payment_status' => 'nullable|in:unpaid,pending_verification,paid,failed,expired',
            'admin_notes'    => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($booking, $validated) {
            $booking->update([
                'status'      => $validated['status'],
                'admin_notes' => $validated['admin_notes'] ?? $booking->admin_notes,
            ]);

            if ($booking->payment && !empty($validated['payment_status'])) {
                $paymentData = [
                    'payment_status' => $validated['payment_status'],
                ];

                if ($validated['payment_status'] === 'paid' && is_null($booking->payment->paid_at)) {
                    $paymentData['paid_at'] = now();
                }

                $booking->payment->update($paymentData);
            }

            // Jika pesanan dibatalkan, bebaskan kursi bus agar bisa dipesan ulang
            if ($validated['status'] === 'cancelled') {
                $booking->bookingSeats()->delete();
            }
        });

        return back()->with('success', 'Status pesanan dan pembayaran berhasil diperbarui.');
    }
}