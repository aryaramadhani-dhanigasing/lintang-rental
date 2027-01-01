@extends('layouts.admin')

@section('title', 'Pesanan & Pembayaran')
@section('header', 'Manajemen Pesanan & Pembayaran')

@section('content')
    <!-- Tab Navigasi Tipe Layanan -->
    <div class="mb-5 flex flex-wrap items-center gap-2 border-b border-slate-200 pb-3">
        <a href="{{ route('admin.bookings.index', ['tab' => 'bus']) }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold transition {{ $activeTab === 'bus' ? 'bg-navy text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
            <span>Tiket Bus Antar-Kota</span>
            <span class="px-2 py-0.5 rounded-full text-xs font-bold tabular-nums {{ $activeTab === 'bus' ? 'bg-electric-cyan text-white' : 'bg-slate-100 text-slate-700' }}">
                {{ $busCount }}
            </span>
        </a>

        <a href="{{ route('admin.bookings.index', ['tab' => 'car']) }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold transition {{ $activeTab === 'car' ? 'bg-navy text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
            <span>Rental Mobil Surabaya</span>
            <span class="px-2 py-0.5 rounded-full text-xs font-bold tabular-nums {{ $activeTab === 'car' ? 'bg-electric-cyan text-white' : 'bg-slate-100 text-slate-700' }}">
                {{ $carCount }}
            </span>
        </a>
    </div>

    <!-- Filter & Pencarian -->
    <form method="GET" action="{{ route('admin.bookings.index') }}"
          class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-5 flex flex-col sm:flex-row gap-3">
        <input type="hidden" name="tab" value="{{ $activeTab }}">

        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari kode booking, nama pemesan, NIK, atau nomor WA..."
               class="flex-1 rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">

        <select name="status" class="rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
            <option value="">Semua Status</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Bayar</option>
            <option value="waiting_verification" {{ request('status') === 'waiting_verification' ? 'selected' : '' }}>Menunggu Verifikasi</option>
            <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Sudah Dibayar</option>
            <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Terkonfirmasi</option>
            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai Total</option>
            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
        </select>

        <div class="flex gap-2">
            <button type="submit"
                    class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium rounded-lg transition">
                Filter
            </button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.bookings.index', ['tab' => $activeTab]) }}"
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

    <!-- Bar Aksi Hapus Massal -->
    <form id="bulkDeleteForm"
          action="{{ route('admin.bookings.bulk-destroy') }}"
          method="POST"
          onsubmit="return confirm('Yakin ingin menghapus permanen semua pesanan yang dipilih? Data pesanan dan file bukti bayar akan dihapus selamanya.')"
          class="mb-4 flex flex-wrap items-center justify-between gap-3 bg-white rounded-xl border border-slate-200 px-4 py-3 shadow-sm">
        @csrf
        @method('DELETE')
        <input type="hidden" name="tab" value="{{ $activeTab }}">

        <p class="text-xs text-slate-600">
            Centang pesanan berstatus <span class="font-semibold text-slate-800">Selesai Total</span> atau <span class="font-semibold text-rose-700">Gagal / Dibatalkan</span> untuk menghapus massal.
        </p>

        <button type="submit"
                id="bulkDeleteBtn"
                disabled
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 disabled:bg-slate-200 disabled:text-slate-400 disabled:cursor-not-allowed text-white text-xs font-semibold transition">
            <span>Hapus Terpilih</span>
            <span id="selectedCountBadge" class="hidden px-1.5 py-0.5 rounded bg-rose-800 text-white text-[11px] tabular-nums">0</span>
        </button>
    </form>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600 uppercase tracking-wider">
                        <th class="py-3.5 px-4 w-10">
                            <input type="checkbox"
                                   id="selectAllBookings"
                                   title="Pilih Semua yang Dapat Dihapus"
                                   class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                        </th>
                        <th class="py-3.5 px-4">Kode Booking</th>
                        <th class="py-3.5 px-4">Pemesan</th>
                        @if ($activeTab === 'bus')
                            <th class="py-3.5 px-4">Rute &amp; Kursi</th>
                        @else
                            <th class="py-3.5 px-4">Unit Mobil, Durasi &amp; Serah Terima</th>
                        @endif
                        <th class="py-3.5 px-4">Waktu Pesan &amp; Selesai</th>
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
                                'pending'              => ['label' => 'Menunggu Bayar', 'class' => 'bg-amber-100 text-amber-800'],
                                'waiting_verification' => ['label' => 'Menunggu Verifikasi', 'class' => 'bg-orange-100 text-orange-700'],
                                'paid', 'verified'     => ['label' => 'Sudah Dibayar', 'class' => 'bg-blue-100 text-blue-700'],
                                'confirmed'            => ['label' => 'Terkonfirmasi', 'class' => 'bg-emerald-100 text-emerald-700'],
                                'completed'            => ['label' => 'Selesai Total', 'class' => 'bg-slate-200 text-slate-800'],
                                'rejected'             => ['label' => 'Ditolak', 'class' => 'bg-rose-100 text-rose-700'],
                                'cancelled'            => ['label' => 'Dibatalkan', 'class' => 'bg-rose-100 text-rose-700'],
                                default                => ['label' => $booking->status, 'class' => 'bg-slate-100 text-slate-700'],
                            };

                            $paymentStatus = $booking->payment->payment_status ?? 'unpaid';
                            $paymentBadge = match($paymentStatus) {
                                'unpaid', 'pending'                          => ['label' => 'Belum Bayar', 'class' => 'bg-slate-100 text-slate-600'],
                                'pending_verification', 'waiting_verification' => ['label' => 'Perlu Verifikasi', 'class' => 'bg-orange-100 text-orange-700'],
                                'paid', 'verified'                           => ['label' => 'Lunas', 'class' => 'bg-emerald-100 text-emerald-700'],
                                'failed', 'rejected'                         => ['label' => 'Gagal', 'class' => 'bg-rose-100 text-rose-700'],
                                'expired'                                    => ['label' => 'Kedaluwarsa', 'class' => 'bg-slate-200 text-slate-600'],
                                default                                      => ['label' => $paymentStatus, 'class' => 'bg-slate-100 text-slate-600'],
                            };

                            $completedAt = $booking->status === 'completed'
                                ? ($booking->completed_at ?? $booking->updated_at)
                                : null;
                        @endphp
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4">
                                @if ($booking->canBeDeleted())
                                    <input type="checkbox"
                                           name="booking_ids[]"
                                           value="{{ $booking->id }}"
                                           form="bulkDeleteForm"
                                           class="booking-checkbox rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-mono font-semibold text-slate-900">{{ $booking->booking_code }}</span>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    {{ $booking->booking_type === 'bus_ticket' ? 'Tiket Bus' : 'Rental Mobil' }}
                                </p>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="font-medium text-slate-900">{{ $booking->customer_name }}</p>
                                <p class="text-xs text-slate-500">{{ $booking->customer_phone }}</p>
                            </td>
                            @if ($activeTab === 'bus')
                                <td class="py-3.5 px-4">
                                    @if ($booking->busSchedule)
                                        <p class="font-medium text-slate-800">
                                            {{ $booking->busSchedule->route->origin ?? '-' }} &rarr; {{ $booking->busSchedule->route->destination ?? '-' }}
                                        </p>
                                        <p class="text-xs text-slate-500">
                                            {{ $booking->start_date->translatedFormat('d M Y') }} &bull;
                                            @if ($booking->bookingSeats->isNotEmpty())
                                                Kursi: {{ $booking->bookingSeats->pluck('busSeat.seat_number')->filter()->implode(', ') }}
                                            @else
                                                {{ $booking->total_days }} Kursi
                                            @endif
                                        </p>
                                    @else
                                        <p class="text-xs text-slate-500">Jadwal tidak tersedia</p>
                                    @endif
                                </td>
                            @else
                                <td class="py-3.5 px-4">
                                    <p class="font-medium text-slate-800">{{ $booking->vehicle->name ?? 'Armada Dihapus' }}</p>
                                    <p class="text-xs text-slate-500">
                                        {{ $booking->start_date->translatedFormat('d M Y') }} ({{ $booking->total_days }} Hari)
                                    </p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">
                                        {{ $booking->handover_method === 'surabaya_delivery' ? 'Antar-Jemput Surabaya' : 'Ambil di Garasi Pusat' }}
                                    </p>
                                </td>
                            @endif
                            <td class="py-3.5 px-4 text-xs text-slate-600 whitespace-nowrap">
                                <p>
                                    <span class="text-slate-400">Dipesan:</span>
                                    <span class="font-medium text-slate-800">{{ $booking->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                </p>
                                <p class="mt-0.5">
                                    <span class="text-slate-400">Selesai:</span>
                                    <span class="font-medium text-slate-800">
                                        {{ $completedAt ? $completedAt->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}
                                    </span>
                                </p>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-900 whitespace-nowrap">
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
                                        Detail &amp; Verifikasi
                                    </a>
                                    @if ($booking->canBeDeleted())
                                        <form action="{{ route('admin.bookings.destroy', $booking) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus permanen riwayat pesanan {{ $booking->booking_code }}? Data pesanan dan file bukti bayar akan dihapus selamanya.')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="tab" value="{{ $activeTab }}">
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
                            <td colspan="9" class="py-10 px-4 text-center text-slate-500">
                                Belum ada data pesanan {{ $activeTab === 'bus' ? 'tiket bus' : 'rental mobil' }} yang masuk.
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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectAll = document.getElementById('selectAllBookings');
            const checkboxes = Array.from(document.querySelectorAll('.booking-checkbox'));
            const bulkBtn = document.getElementById('bulkDeleteBtn');
            const badge = document.getElementById('selectedCountBadge');

            function syncBulkState() {
                const checkedCount = checkboxes.filter(cb => cb.checked).length;
                if (bulkBtn) {
                    bulkBtn.disabled = checkedCount === 0;
                }
                if (badge) {
                    badge.textContent = checkedCount;
                    badge.classList.toggle('hidden', checkedCount === 0);
                }
                if (selectAll) {
                    selectAll.disabled = checkboxes.length === 0;
                    selectAll.checked = checkboxes.length > 0 && checkedCount === checkboxes.length;
                    selectAll.indeterminate = checkedCount > 0 && checkedCount < checkboxes.length;
                }
            }

            if (selectAll) {
                selectAll.addEventListener('change', function () {
                    checkboxes.forEach(cb => {
                        cb.checked = selectAll.checked;
                    });
                    syncBulkState();
                });
            }

            checkboxes.forEach(cb => cb.addEventListener('change', syncBulkState));
            syncBulkState();
        });
    </script>
@endsection
