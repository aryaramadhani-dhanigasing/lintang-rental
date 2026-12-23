@extends('layouts.admin')

@section('title', 'Kategori Layanan')
@section('header', 'Master Kategori Layanan')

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
        <div class="p-6 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-base font-semibold text-slate-800">Daftar Kategori Layanan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kelola jenis layanan sewa mobil maupun tiket bus.</p>
            </div>
            <a href="{{ route('admin.categories.create') }}"
                class="inline-flex items-center px-4 py-2 bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold text-sm rounded-lg transition">
                + Tambah Kategori
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600 uppercase">
                        <th class="py-3.5 px-6">No</th>
                        <th class="py-3.5 px-6">Nama Kategori</th>
                        <th class="py-3.5 px-6">Tipe Sistem</th>
                        <th class="py-3.5 px-6">Jumlah Armada</th>
                        <th class="py-3.5 px-6">Deskripsi</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    @forelse ($categories as $index => $category)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3.5 px-6 text-slate-500">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-6 font-medium text-slate-800">{{ $category->name }}</td>
                            <td class="py-3.5 px-6 whitespace-nowrap">
                                @if ($category->type === 'car')
                                    <span
                                        class="inline-block whitespace-nowrap px-2.5 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700">Mobil
                                        (Sewa Unit)</span>
                                @else
                                    <span
                                        class="inline-block whitespace-nowrap px-2.5 py-1 text-xs font-medium rounded-full bg-purple-100 text-purple-700">Bus
                                        (Tiket Kursi)</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-6 text-slate-600">{{ $category->vehicles_count }} Unit</td>
                            <td class="py-3.5 px-6 text-slate-500 max-w-xs truncate">{{ $category->description ?? '-' }}
                            </td>
                            <td class="py-3.5 px-6 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                    class="inline-block px-3 py-1.5 text-xs font-medium text-amber-700 bg-amber-50 hover:bg-amber-100 rounded-md">
                                    Edit
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                    class="inline-block"
                                    onsubmit="return confirm('Yakin ingin menghapus kategori {{ $category->name }}?')">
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
                            <td colspan="6" class="py-8 px-6 text-center text-slate-500">Belum ada kategori layanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
