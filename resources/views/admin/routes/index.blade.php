@extends('layouts.admin')

@section('title', 'Rute & Peta Perjalanan')
@section('header', 'Master Rute & Peta Perjalanan')

@section('content')
    @if (session('success'))
        <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 p-4 text-sm text-rose-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-slate-800">Daftar Rute Perjalanan Bus</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kelola titik keberangkatan, tujuan, estimasi waktu, dan koordinat GPS peta.</p>
            </div>
            <a href="{{ route('admin.routes.create') }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold text-sm rounded-lg transition whitespace-nowrap">
                + Tambah Rute
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600 uppercase">
                        <th class="py-3.5 px-6">Asal Keberangkatan</th>
                        <th class="py-3.5 px-6">Tujuan</th>
                        <th class="py-3.5 px-6">Jarak & Durasi</th>
                        <th class="py-3.5 px-6">Koordinat Peta</th>
                        <th class="py-3.5 px-6">Jadwal Aktif</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    @forelse ($routes as $route)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3.5 px-6 font-semibold text-slate-800 whitespace-nowrap">
                                {{ $route->origin }}
                            </td>
                            <td class="py-3.5 px-6 font-semibold text-slate-800 whitespace-nowrap">
                                {{ $route->destination }}
                            </td>
                            <td class="py-3.5 px-6 whitespace-nowrap text-slate-600">
                                <span>{{ $route->distance_km ? $route->distance_km . ' km' : '-' }}</span>
                                <span class="block text-xs text-slate-400">{{ $route->estimated_duration ?? 'Belum diisi' }}</span>
                            </td>
                            <td class="py-3.5 px-6 whitespace-nowrap">
                                @if ($route->origin_lat && $route->origin_lng && $route->destination_lat && $route->destination_lng)
                                    <span class="inline-block px-2.5 py-1 text-xs font-medium rounded-full bg-emerald-100 text-emerald-700">
                                        GPS Lengkap
                                    </span>
                                @else
                                    <span class="inline-block px-2.5 py-1 text-xs font-medium rounded-full bg-slate-100 text-slate-600">
                                        Belum Ada Pin
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-6 whitespace-nowrap text-slate-600">
                                {{ $route->bus_schedules_count }} Jadwal
                            </td>
                            <td class="py-3.5 px-6 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.routes.edit', $route) }}"
                                   class="inline-block px-3 py-1.5 text-xs font-medium text-amber-700 bg-amber-50 hover:bg-amber-100 rounded-md">
                                    Edit
                                </a>
                                <form action="{{ route('admin.routes.destroy', $route) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('Yakin ingin menghapus rute {{ $route->origin }} - {{ $route->destination }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 text-xs font-medium text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-md">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 px-6 text-center text-slate-500">Belum ada rute perjalanan terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection