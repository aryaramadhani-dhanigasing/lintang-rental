@extends('layouts.admin')

@section('title', 'Pesanan & Pembayaran')
@section('header', 'Manajemen Pesanan & Pembayaran')

@section('content')
    <!-- Filter & Pencarian -->
    <form method="GET" action="{{ route('admin.bookings.index') }}"
          class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-6 flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari kode booking, nama pemesan, atau nomor WA..."
               class="flex-1 rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">

        <select name="booking_type" class="rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
            <option value="">Semua Layanan</option>
            <option value="bus_ticket" {{ request('booking_type') === 'bus_ticket' ? 'selected' : '' }}>Tiket Bus</option>
            <option value="car_rental" {{ request('booking_type') === 'car_rental' ? 'selected' : '' }}>Sewa Mobil</option>
        </select>

        <select name="status" class="rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
            <option value="">Semua Status</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Bayar</option>
            <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Sudah Dibayar</option>
            <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Terkonfirmasi</option>
            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
        </select>

        <div class="flex gap-2">
            <button type="submit"
                    class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium rounded-lg transition">
                Filter
            </button>
            @if(request()->hasAny(['search', 'booking_type', 'status']))
                <a href="{{ route('admin.bookings.index') }}"
                   class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-medium rounded-lg transition">
                    Reset
                </a>
            @endif
        </div>
    </form>

    @if (session('success'))
        <div class="mb-4 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600 uppercase tracking-wider">
                        <th class="py-3.5 px-4">Kode Booking</th>
                        <th class="py-3.5 px-4">Pemesan</th>
                        <th class="py-3.5 px-4">Detail Layanan</th>
                        <th class="py-3.5 px-4">Total Tagihan</th>
                        <th class="py-3.5 px-4">Pembayaran</th>
                        <th class="py-3.5 px-4">Status Pesanan</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    @forelse ($bookings as $booking)
                        @php
                            $bookingBadge = match($booking->status) {
                                'pending'   => ['label' => 'Menunggu Bayar', 'class' => 'bg-amber-100 text-amber-800'],
                                'paid'      => ['label' => 'Sudah Dibayar', 'class' => 'bg-blue-100 text-blue-700'],
                                'confirmed' => ['label' => 'Terkonfirmasi', 'class' => 'bg-emerald-100 text-emerald-700'],
                                'completed' => ['label' => 'Selesai', 'class' => 'bg-slate-200 text-slate-700'],
                                'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-rose-100 text-rose-700'],
                                default     => ['label' => $booking->status, 'class' => 'bg-slate-100 text-slate-700'],
                            };

                            $paymentStatus = $booking->payment->payment_status ?? 'unpaid';
                            $paymentBadge = match($paymentStatus) {
                                'unpaid'               => ['label' => 'Belum Bayar', 'class' => 'bg-slate-100 text-slate-600'],
                                'pending_verification' => ['label' => 'Perlu Verifikasi', 'class' => 'bg-orange-100 text-orange-700'],
                                'paid'                 => ['label' => 'Lunas', 'class' => 'bg-emerald-100 text-emerald-700'],
                                'failed'               => ['label' => 'Gagal', 'class' => 'bg-rose-100 text-rose-700'],
                                'expired'              => ['label' => 'Kedaluwarsa', 'class' => 'bg-slate-200 text-slate-600'],
                                default                => ['label' => $paymentStatus, 'class' => 'bg-slate-100 text-slate-600'],
                            };
                        @endphp
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4">
                                <span class="font-mono font-semibold text-slate-900">{{ $booking->booking_code }}</span>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    {{ $booking->booking_type === 'bus_ticket' ? 'Tiket Bus' : 'Sewa Mobil' }}
                                </p>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="font-medium text-slate-900">{{ $booking->customer_name }}</p>
                                <p class="text-xs text-slate-500">{{ $booking->customer_phone }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                @if ($booking->booking_type === 'bus_ticket' && $booking->busSchedule)
                                    <p class="font-medium text-slate-800">
                                        {{ $booking->busSchedule->route->origin ?? '-' }} &rarr; {{ $booking->busSchedule->route->destination ?? '-' }}
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        {{ $booking->start_date->translatedFormat('d M Y') }} &bull; {{ $booking->total_days }} Kursi
                                    </p>
                                @else
                                    <p class="font-medium text-slate-800">{{ $booking->vehicle->name ?? 'Armada Dihapus' }}</p>
                                    <p class="text-xs text-slate-500">
                                        {{ $booking->start_date->translatedFormat('d M Y') }} ({{ $booking->total_days }} Hari)
                                    </p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-900">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $paymentBadge['class'] }}">
                                    {{ $paymentBadge['label'] }}
                                </span>
                                @if($booking->payment)
                                    <p class="text-[11px] text-slate-500 mt-1 uppercase">
                                        {{ $booking->payment->payment_method === 'midtrans' ? 'Midtrans' : 'Transfer Manual' }}
                                    </p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $bookingBadge['class'] }}">
                                    {{ $bookingBadge['label'] }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.bookings.show', $booking) }}"
                                       class="inline-block px-3 py-1.5 text-xs font-semibold text-slate-900 bg-amber-400 hover:bg-amber-500 rounded-md transition">
                                        Detail & Verifikasi
                                    </a>
                                    @if ($booking->canBeDeleted())
                                        <form action="{{ route('admin.bookings.destroy', $booking) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus permanen riwayat pesanan {{ $booking->booking_code }}? Data pesanan dan file bukti bayar akan dihapus selamanya.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold px-3 py-2 rounded-lg transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 px-4 text-center text-slate-500">
                                Belum ada data pesanan yang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($bookings->hasPages())
            <div class="px-4 py-3 border-t border-slate-200 bg-slate-50">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
@endsection