@extends('layouts.admin')

@section('title', 'Jadwal Keberangkatan Bus')
@section('header', 'Manajemen Jadwal Keberangkatan Bus')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <p class="text-sm text-slate-600">Atur jadwal keberangkatan bus, rute perjalanan, armada, serta tarif per kursi.</p>
        <a href="{{ route('admin.bus-schedules.create') }}"
           class="inline-flex items-center justify-center px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold text-sm rounded-lg shadow-sm transition">
            + Tambah Jadwal Bus
        </a>
    </div>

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
                        <th class="py-3.5 px-4">Tanggal & Jam</th>
                        <th class="py-3.5 px-4">Rute Perjalanan</th>
                        <th class="py-3.5 px-4">Armada Bus</th>
                        <th class="py-3.5 px-4">Harga / Kursi</th>
                        <th class="py-3.5 px-4">Kursi Terisi</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    @forelse ($schedules as $schedule)
                        @php
                            $statusBadge = match($schedule->status) {
                                'scheduled' => ['label' => 'Terjadwal', 'class' => 'bg-blue-100 text-blue-700'],
                                'departed'  => ['label' => 'Berangkat', 'class' => 'bg-amber-100 text-amber-800'],
                                'completed' => ['label' => 'Selesai', 'class' => 'bg-emerald-100 text-emerald-700'],
                                'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-rose-100 text-rose-700'],
                                default     => ['label' => $schedule->status, 'class' => 'bg-slate-100 text-slate-700'],
                            };
                        @endphp
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4">
                                <p class="font-semibold text-slate-900">{{ $schedule->departure_date->translatedFormat('d M Y') }}</p>
                                <p class="text-xs text-slate-500">
                                    Berangkat {{ \Carbon\Carbon::parse($schedule->departure_time)->format('H:i') }} WIB
                                    @if($schedule->arrival_time)
                                        &bull; Tiba {{ \Carbon\Carbon::parse($schedule->arrival_time)->format('H:i') }}
                                    @endif
                                </p>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="font-medium text-slate-800">{{ $schedule->route->origin }}</p>
                                <p class="text-xs text-slate-500">&rarr; {{ $schedule->route->destination }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="font-medium text-slate-800">{{ $schedule->vehicle->name }}</p>
                                <p class="text-xs text-slate-500">
                                    {{ $schedule->vehicle->plate_number }} &bull; {{ $schedule->vehicle->category->name ?? '-' }}
                                </p>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-900">
                                Rp {{ number_format($schedule->price_per_seat, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-700">
                                <span class="font-semibold">{{ $schedule->booking_seats_count }}</span> / {{ $schedule->vehicle->capacity }} kursi
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $statusBadge['class'] }}">
                                    {{ $statusBadge['label'] }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.bus-schedules.edit', $schedule) }}"
                                   class="inline-block px-3 py-1.5 text-xs font-medium text-amber-700 bg-amber-50 hover:bg-amber-100 rounded-md transition">
                                    Edit
                                </a>
                                <form action="{{ route('admin.bus-schedules.destroy', $schedule) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('Yakin ingin menghapus jadwal keberangkatan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 text-xs font-medium text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-md transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 px-4 text-center text-slate-500">
                                Belum ada jadwal keberangkatan bus. Klik <strong>+ Tambah Jadwal Bus</strong> untuk membuat jadwal baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($schedules->hasPages())
            <div class="px-4 py-3 border-t border-slate-200 bg-slate-50">
                {{ $schedules->links() }}
            </div>
        @endif
    </div>
@endsection