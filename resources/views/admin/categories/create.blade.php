@extends('layouts.admin')

@section('title', 'Tambah Kategori Layanan')
@section('header', 'Tambah Kategori Layanan Baru')

@section('content')
    <div class="max-w-2xl bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kategori <span class="text-rose-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Sewa Mobil VIP / Bus Pariwisata"
                       class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Tipe Alur Sistem <span class="text-rose-500">*</span></label>
                <select name="type" class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                    <option value="">-- Pilih Tipe Layanan --</option>
                    <option value="car" {{ old('type') === 'car' ? 'selected' : '' }}>Mobil (Disewa per Hari / Unit)</option>
                    <option value="bus" {{ old('type') === 'bus' ? 'selected' : '' }}>Bus (Tiket per Kursi & Jadwal)</option>
                </select>
                @error('type') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Singkat</label>
                <textarea name="description" rows="3" placeholder="Jelaskan secara singkat layanan kategori ini..."
                          class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">{{ old('description') }}</textarea>
                @error('description') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.categories.index') }}"
                   class="px-4 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2 text-sm font-semibold text-slate-900 bg-amber-500 hover:bg-amber-600 rounded-lg">
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>
@endsection