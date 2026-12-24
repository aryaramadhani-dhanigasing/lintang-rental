@extends('layouts.admin')

@section('title', 'Edit Armada')
@section('header', 'Edit Unit Armada')

@section('content')
    <div class="max-w-3xl bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <form action="{{ route('admin.vehicles.update', $vehicle) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kategori Layanan <span class="text-rose-500">*</span></label>
                    <select name="category_id" class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $vehicle->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }} ({{ $category->type === 'car' ? 'Mobil' : 'Bus' }})
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kendaraan / Bus <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $vehicle->name) }}"
                           class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                    @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Polisi <span class="text-rose-500">*</span></label>
                    <input type="text" name="plate_number" value="{{ old('plate_number', $vehicle->plate_number) }}"
                           class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm uppercase">
                    @error('plate_number') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kapasitas Kursi <span class="text-rose-500">*</span></label>
                    <input type="number" name="capacity" value="{{ old('capacity', $vehicle->capacity) }}" min="1" max="80"
                           class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                    @error('capacity') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tarif Dasar / Hari (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" name="price_per_day" value="{{ old('price_per_day', $vehicle->price_per_day) }}" min="0"
                           class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                    @error('price_per_day') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Status Operasional <span class="text-rose-500">*</span></label>
                    <select name="status" class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                        <option value="available" {{ old('status', $vehicle->status) === 'available' ? 'selected' : '' }}>Tersedia (Siap Disewa)</option>
                        <option value="maintenance" {{ old('status', $vehicle->status) === 'maintenance' ? 'selected' : '' }}>Dalam Perawatan (Servis)</option>
                        <option value="inactive" {{ old('status', $vehicle->status) === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                    @error('status') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Ganti Foto Armada (Opsional)</label>
                    @if ($vehicle->photo)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $vehicle->photo) }}" alt="{{ $vehicle->name }}" class="h-16 rounded-lg border border-slate-200 object-cover">
                        </div>
                    @endif
                    <input type="file" name="photo" accept="image/*"
                           class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100">
                    @error('photo') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Fasilitas Armada (Pisahkan dengan koma)</label>
                <input type="text" name="facilities"
                       value="{{ old('facilities', is_array($vehicle->facilities) ? implode(', ', $vehicle->facilities) : '') }}"
                       class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                @error('facilities') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.vehicles.index') }}"
                   class="px-4 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2 text-sm font-semibold text-slate-900 bg-amber-500 hover:bg-amber-600 rounded-lg">
                    Perbarui Armada
                </button>
            </div>
        </form>
    </div>
@endsection