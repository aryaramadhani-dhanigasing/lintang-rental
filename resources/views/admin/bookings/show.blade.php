@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $booking->booking_code)
@section('header', 'Detail Pesanan & Verifikasi Pembayaran')

@section('content')
@php
    $activeTab = $booking->booking_type === 'car_rental' ? 'car' : 'bus';
    $completedAt = $booking->status === 'completed'
        ? ($booking->completed_at ?? $booking->updated_at)
        : null;
@endphp
<div class="mb-5">
    <a href="{{ route('admin.bookings.index', ['tab' => $activeTab]) }}"
        class="inline-flex items-center text-sm font-medium text-slate-600 hover:text-slate-900">
        &larr; Kembali ke Daftar Pesanan
    </a>
</div>

@if (session('success'))
<div class="mb-5 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
    {{ session('success') }}
</div>
@endif

@if (session('error'))
<div class="mb-5 p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-sm">
    {{ session('error') }}
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Kolom Kiri (2/3): Rincian Pesanan & Pembayaran -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Kartu Informasi Pemesan & Layanan -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider">Kode Booking</p>
                    <h2 class="text-xl font-mono font-bold text-slate-900">{{ $booking->booking_code }}</h2>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                    {{ $booking->booking_type === 'bus_ticket' ? 'Tiket Bus Antar Kota' : 'Sewa / Carter Mobil' }}
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-slate-500 text-xs">Nama Pemesan</p>
                    <p class="font-semibold text-slate-900">{{ $booking->customer_name }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs">Nomor WhatsApp</p>
                    <p class="font-semibold text-slate-900">{{ $booking->customer_phone }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs">Email</p>
                    <p class="font-medium text-slate-800">{{ $booking->customer_email ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs">Tanggal Mulai / Berangkat</p>
                    <p class="font-semibold text-slate-900">
                        {{ $booking->start_date->translatedFormat('d F Y') }}
                        @if($booking->end_date)
                        s/d {{ $booking->end_date->translatedFormat('d F Y') }}
                        @endif
                    </p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs">Tanggal Dipesan</p>
                    <p class="font-semibold text-slate-900">
                        {{ $booking->created_at->translatedFormat('d M Y, H:i') }} WIB
                    </p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs">Tanggal Diselesaikan</p>
                    <p class="font-semibold text-slate-900">
                        {{ $completedAt ? $completedAt->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}
                    </p>
                </div>
            </div>

            @if ($booking->pickup_address)
            <div class="pt-2">
                <p class="text-slate-500 text-xs">Alamat Penjemputan / Catatan Pelanggan</p>
                <p class="text-sm text-slate-800 bg-slate-50 p-3 rounded-lg mt-1 border border-slate-200">
                    {{ $booking->pickup_address }}
                </p>
            </div>
            @endif

            <!-- Rincian Armada / Rute / Kursi -->
            <div class="pt-4 border-t border-slate-100">
                @if ($booking->booking_type === 'bus_ticket' && $booking->busSchedule)
                <p class="text-xs font-semibold text-slate-500 uppercase mb-2">Detail Perjalanan Bus</p>
                <div class="bg-slate-50 rounded-lg p-4 border border-slate-200 space-y-2 text-sm">
                    <p class="font-bold text-slate-900">
                        {{ $booking->busSchedule->route->origin ?? '-' }} &rarr; {{
                        $booking->busSchedule->route->destination ?? '-' }}
                    </p>
                    <p class="text-slate-600">
                        Armada: <strong>{{ $booking->busSchedule->vehicle->name ?? '-' }}</strong>
                        ({{ $booking->busSchedule->vehicle->plate_number ?? '-' }}) &bull;
                        Jam Berangkat: <strong>{{
                            \Carbon\Carbon::parse($booking->busSchedule->departure_time)->format('H:i') }} WIB</strong>
                    </p>
                    @if($booking->bookingSeats->isNotEmpty())
                    <div class="pt-2">
                        <p class="text-xs text-slate-500 mb-1.5">Nomor Kursi yang Dipesan:</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($booking->bookingSeats as $seatItem)
                            <span class="px-2.5 py-1 bg-amber-100 text-amber-900 font-semibold text-xs rounded-md">
                                Kursi {{ $seatItem->busSeat->seat_number ?? '-' }}
                                @if($seatItem->passenger_name) ({{ $seatItem->passenger_name }}) @endif
                            </span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
                @else
                <p class="text-xs font-semibold text-slate-500 uppercase mb-2">Detail Armada Sewa</p>
                <div class="bg-slate-50 rounded-lg p-4 border border-slate-200 text-sm">
                    <p class="font-bold text-slate-900">{{ $booking->vehicle->name ?? 'Armada Tidak Tersedia' }}</p>
                    <p class="text-slate-600">
                        Plat Nomor: {{ $booking->vehicle->plate_number ?? '-' }} &bull; Durasi: {{ $booking->total_days
                        }} Hari
                    </p>
                </div>
                @endif
            </div>
        </div>

        <!-- Kartu Informasi Pembayaran -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-4">
            <h3 class="text-base font-bold text-slate-900">Informasi Pembayaran</h3>

            @if ($booking->payment)
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                <div>
                    <p class="text-xs text-slate-500">Metode Pembayaran</p>
                    <p class="font-semibold text-slate-900 uppercase">
                        {{ $booking->payment->payment_method === 'midtrans' ? 'Midtrans Gateway' : 'Transfer Bank
                        Manual' }}
                    </p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Total Tagihan</p>
                    <p class="font-bold text-lg text-emerald-700">
                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                    </p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Waktu Lunas</p>
                    <p class="font-medium text-slate-800">
                        {{ $booking->payment->paid_at ?
                        \Carbon\Carbon::parse($booking->payment->paid_at)->translatedFormat('d M Y, H:i') . ' WIB' :
                        'Belum Lunas' }}
                    </p>
                </div>
            </div>

            @if ($booking->payment->midtrans_order_id)
            <div class="text-xs text-slate-600 bg-slate-50 p-3 rounded-lg border border-slate-200">
                Midtrans Order ID: <span class="font-mono font-semibold">{{ $booking->payment->midtrans_order_id
                    }}</span>
                @if($booking->payment->midtrans_transaction_type)
                ({{ strtoupper($booking->payment->midtrans_transaction_type) }})
                @endif
            </div>
            @endif

            @if ($booking->payment->proof_image)
            <div class="pt-2">
                <p class="text-xs font-medium text-slate-700 mb-2">Bukti Transfer Pelanggan:</p>
                <a href="{{ asset('storage/' . $booking->payment->proof_image) }}" target="_blank" class="inline-block">
                    <img src="{{ asset('storage/' . $booking->payment->proof_image) }}" alt="Bukti Transfer"
                        class="max-h-72 rounded-lg border border-slate-300 shadow-sm hover:opacity-90 transition">
                </a>
                <p class="text-[11px] text-slate-500 mt-1">Klik gambar untuk memperbesar di tab baru.</p>
            </div>
            @endif
            @else
            <p class="text-sm text-slate-500">Belum ada rekaman transaksi pembayaran untuk pesanan ini.</p>
            @endif
        </div>
    </div>

    <!-- Kolom Kanan (1/3): Panel Aksi Admin -->
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h3 class="text-base font-bold text-slate-900 mb-4">Tindakan & Verifikasi Admin</h3>

            <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Status Pesanan</label>
                    <select name="status"
                        class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                        <option value="pending" {{ $booking->status === 'pending' ? 'selected' : '' }}>Menunggu Bayar
                            (Pending)</option>
                        <option value="paid" {{ $booking->status === 'paid' ? 'selected' : '' }}>Sudah Dibayar (Paid)
                        </option>
                        <option value="confirmed" {{ $booking->status === 'confirmed' ? 'selected' : '' }}>Terkonfirmasi
                            / E-Ticket Terbit</option>
                        <option value="completed" {{ $booking->status === 'completed' ? 'selected' : '' }}>Selesai Total (Completed)</option>
                        <option value="cancelled" {{ $booking->status === 'cancelled' ? 'selected' : '' }}>Batalkan
                            Pesanan (Cancelled)</option>
                    </select>
                </div>

                @if ($booking->payment)
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Status Pembayaran</label>
                    <select name="payment_status"
                        class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                        <option value="unpaid" {{ $booking->payment->payment_status === 'unpaid' ? 'selected' : ''
                            }}>Belum Bayar (Unpaid)</option>
                        <option value="pending_verification" {{ $booking->payment->payment_status ===
                            'pending_verification' ? 'selected' : '' }}>Menunggu Verifikasi Admin</option>
                        <option value="paid" {{ $booking->payment->payment_status === 'paid' ? 'selected' : '' }}>Lunas
                            / Sah (Paid)</option>
                        <option value="failed" {{ $booking->payment->payment_status === 'failed' ? 'selected' : ''
                            }}>Gagal / Ditolak (Failed)</option>
                        <option value="expired" {{ $booking->payment->payment_status === 'expired' ? 'selected' : ''
                            }}>Kedaluwarsa (Expired)</option>
                    </select>
                </div>
                @endif

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Internal Admin</label>
                    <textarea name="admin_notes" rows="3" placeholder="Misal: Mutasi BCA sudah dicek masuk..."
                        class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">{{ old('admin_notes', $booking->admin_notes) }}</textarea>
                </div>

                <button type="submit"
                    class="w-full py-2.5 px-4 bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold text-sm rounded-lg shadow-sm transition">
                    Simpan Perubahan Status
                </button>
            </form>

            @if ($booking->status !== 'completed' && in_array($booking->status, ['paid', 'verified', 'confirmed'], true))
                <div class="mt-4 pt-4 border-t border-slate-200">
                    <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="completed">
                        @if ($booking->payment)
                            <input type="hidden" name="payment_status" value="{{ $booking->payment->payment_status }}">
                        @endif
                        <button type="submit"
                                class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm rounded-lg shadow-sm transition">
                            Tandai Selesai Total
                        </button>
                    </form>
                </div>
            @endif

            @if ($booking->canBeDeleted())
                <div class="mt-6 pt-5 border-t border-slate-200">
                    <form action="{{ route('admin.bookings.destroy', $booking) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus permanen riwayat pesanan {{ $booking->booking_code }}? Data pesanan dan file bukti bayar akan dihapus selamanya.')">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="tab" value="{{ $activeTab }}">
                        <button type="submit"
                                class="w-full py-2.5 px-4 bg-rose-600 hover:bg-rose-700 text-white font-semibold text-sm rounded-lg shadow-sm transition">
                            Hapus Permanen Pesanan
                        </button>
                    </form>
                </div>
            @endif

            @php
            $waTemplates = \App\Models\WhatsappTemplate::where('is_active', true)->get();
            $cleanPhone = preg_replace('/[^0-9]/', '', $booking->customer_phone);
            if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '62' . substr($cleanPhone, 1);
            }

            $serviceDetail = $booking->booking_type === 'bus_ticket' && $booking->busSchedule
            ? ($booking->busSchedule->route->origin ?? '-') . ' -> ' . ($booking->busSchedule->route->destination ??
            '-') . ' (' . ($booking->busSchedule->vehicle->name ?? 'Bus') . ')'
            : ($booking->vehicle->name ?? 'Armada Sewa') . ' (' . $booking->total_days . ' Hari)';

            $replacements = [
            '{customer_name}' => $booking->customer_name,
            '{booking_code}' => $booking->booking_code,
            '{service_detail}' => $serviceDetail,
            '{start_date}' => $booking->start_date->translatedFormat('d F Y'),
            '{total_price}' => 'Rp ' . number_format($booking->total_price, 0, ',', '.'),
            ];
            @endphp

            @if($waTemplates->isNotEmpty())
            <div class="mt-6 pt-5 border-t border-slate-200 space-y-2.5">
                <p class="text-xs font-bold text-slate-700 uppercase tracking-wider">Kirim Notifikasi WhatsApp</p>
                @foreach($waTemplates as $tpl)
                @php
                $parsedMessage = str_replace(array_keys($replacements), array_values($replacements), $tpl->message);
                $waUrl = 'https://wa.me/' . $cleanPhone . '?text=' . urlencode($parsedMessage);
                @endphp
                <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                    class="flex items-center justify-between w-full px-3.5 py-2 text-xs font-semibold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-lg transition">
                    <span>{{ $tpl->title }}</span>
                    <span>Kirim &rarr;</span>
                </a>
                @endforeach
            </div>
            @endif

        </div>
    </div>
</div>
@endsection