@extends('layouts.admin')

@section('title', 'Armada Mobil & Bus')
@section('header', 'Master Armada Mobil & Bus')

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
                <h2 class="text-base font-semibold text-slate-800">Daftar Unit Armada</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kelola armada mobil sewaan dan bus pariwisata/antar kota.</p>
            </div>
            <a href="{{ route('admin.vehicles.create') }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold text-sm rounded-lg transition whitespace-nowrap">
                + Tambah Armada
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600 uppercase">
                        <th class="py-3.5 px-6">Armada</th>
                        <th class="py-3.5 px-6">Kategori</th>
                        <th class="py-3.5 px-6">Plat Nomor</th>
                        <th class="py-3.5 px-6">Kapasitas</th>
                        <th class="py-3.5 px-6">Tarif Dasar</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    @forelse ($vehicles as $vehicle)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3.5 px-6">
                                <div class="flex items-center gap-3">
                                    @if ($vehicle->photo)
                                        <img src="{{ asset('storage/' . $vehicle->photo) }}" alt="{{ $vehicle->name }}"
                                             class="w-12 h-10 object-cover rounded-lg border border-slate-200 shrink-0">
                                    @else
                                        <div class="w-12 h-10 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-[10px] text-slate-400 shrink-0">
                                            No Foto
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-slate-800 whitespace-nowrap">{{ $vehicle->name }}</p>
                                        @if (is_array($vehicle->facilities) && count($vehicle->facilities) > 0)
                                            <p class="text-xs text-slate-500 max-w-[200px] truncate">{{ implode(', ', $vehicle->facilities) }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-6 whitespace-nowrap">
                                <span class="text-xs font-medium text-slate-700">{{ $vehicle->category->name }}</span>
                            </td>
                            <td class="py-3.5 px-6 whitespace-nowrap font-mono text-xs text-slate-700">
                                {{ $vehicle->plate_number }}
                            </td>
                            <td class="py-3.5 px-6 whitespace-nowrap text-slate-600">
                                {{ $vehicle->capacity }} Kursi
                                @if ($vehicle->category->type === 'bus')
                                    <span class="block text-[11px] text-purple-600">({{ $vehicle->seats_count }} denah terdaftar)</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-6 whitespace-nowrap font-medium text-slate-800">
                                Rp {{ number_format($vehicle->price_per_day, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-6 whitespace-nowrap">
                                @if ($vehicle->status === 'available')
                                    <span class="inline-block whitespace-nowrap px-2.5 py-1 text-xs font-medium rounded-full bg-emerald-100 text-emerald-700">Tersedia</span>
                                @elseif ($vehicle->status === 'maintenance')
                                    <span class="inline-block whitespace-nowrap px-2.5 py-1 text-xs font-medium rounded-full bg-amber-100 text-amber-700">Perawatan</span>
                                @else
                                    <span class="inline-block whitespace-nowrap px-2.5 py-1 text-xs font-medium rounded-full bg-rose-100 text-rose-700">Tidak Aktif</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-6 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.vehicles.edit', $vehicle) }}"
                                   class="inline-block px-3 py-1.5 text-xs font-medium text-amber-700 bg-amber-50 hover:bg-amber-100 rounded-md">
                                    Edit
                                </a>
                                <form action="{{ route('admin.vehicles.destroy', $vehicle) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('Yakin ingin menghapus armada {{ $vehicle->name }}?')">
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
                            <td colspan="7" class="py-8 px-6 text-center text-slate-500">Belum ada unit armada terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection