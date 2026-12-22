@extends('layouts.admin')

@section('title', 'Dashboard Ringkasan')
@section('header', 'Ringkasan Operasional Lintang-Rental')

@section('content')
    <!-- Kartu Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Armada</p>
            <p class="text-3xl font-bold text-slate-800 mt-2">{{ $totalArmada }} <span class="text-sm font-normal text-slate-500">Unit</span></p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Master Rute Bus</p>
            <p class="text-3xl font-bold text-slate-800 mt-2">{{ $totalRute }} <span class="text-sm font-normal text-slate-500">Rute</span></p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Jadwal Bus Aktif</p>
            <p class="text-3xl font-bold text-amber-600 mt-2">{{ $jadwalAktif }} <span class="text-sm font-normal text-slate-500">Jadwal</span></p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pesanan Menunggu Bayar</p>
            <p class="text-3xl font-bold text-rose-600 mt-2">{{ $pesananPending }} <span class="text-sm font-normal text-slate-500">/ {{ $pesananMasuk }} Total</span></p>
        </div>
    </div>

    <!-- Tabel Pesanan Terbaru -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-bold text-slate-800">5 Pesanan Terbaru</h2>
            <span class="text-xs text-slate-500">Data otomatis dari transaksi customer</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Kode Booking</th>
                        <th class="px-6 py-3">Pemesan</th>
                        <th class="px-6 py-3">Layanan</th>
                        <th class="px-6 py-3">Total Tagihan</th>
                        <th class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($pesananTerbaru as $booking)
                        <tr>
                            <td class="px-6 py-4 font-mono font-semibold text-slate-800">{{ $booking->booking_code }}</td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-800">{{ $booking->customer_name }}</div>
                                <div class="text-xs text-slate-500">{{ $booking->customer_phone }}</div>
                            </td>
                            <td class="px-6 py-4">
                                {{ $booking->booking_type === 'car_rental' ? 'Sewa Mobil' : 'Tiket Bus' }}
                            </td>
                            <td class="px-6 py-4 font-semibold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                    {{ strtoupper($booking->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-400">
                                Belum ada transaksi pesanan masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection