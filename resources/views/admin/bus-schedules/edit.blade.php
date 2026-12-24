@extends('layouts.admin')

@section('title', 'Edit Jadwal Bus')
@section('header', 'Edit Jadwal Keberangkatan Bus')

@section('content')
    <div class="max-w-3xl bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <form action="{{ route('admin.bus-schedules.update', $busSchedule) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Pilih Rute Perjalanan <span class="text-rose-500">*</span></label>
                <select name="route_id" class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                    <option value="">-- Pilih Rute Asal & Tujuan --</option>
                    @foreach ($routes as $route)
                        <option value="{{ $route->id }}" {{ old('route_id', $busSchedule->route_id) == $route->id ? 'selected' : '' }}>
                            {{ $route->origin }} &rarr; {{ $route->destination }}
                            @if($route->distance_km) ({{ $route->distance_km }} km) @endif
                        </option>
                    @endforeach
                </select>
                @error('route_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Pilih Armada Bus <span class="text-rose-500">*</span></label>
                <select name="vehicle_id" class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                    <option value="">-- Pilih Armada --</option>
                    @foreach ($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}" {{ old('vehicle_id', $busSchedule->vehicle_id) == $vehicle->id ? 'selected' : '' }}>
                            {{ $vehicle->name }} ({{ $vehicle->plate_number }}) - {{ $vehicle->category->name ?? 'Umum' }} [{{ $vehicle->capacity }} Kursi]
                        </option>
                    @endforeach
                </select>
                @error('vehicle_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Berangkat <span class="text-rose-500">*</span></label>
                    <input type="date" name="departure_date" value="{{ old('departure_date', $busSchedule->departure_date->format('Y-m-d')) }}"
                           class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                    @error('departure_date') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Jam Berangkat <span class="text-rose-500">*</span></label>
                    <input type="time" name="departure_time" value="{{ old('departure_time', \Carbon\Carbon::parse($busSchedule->departure_time)->format('H:i')) }}"
                           class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                    @error('departure_time') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Estimasi Jam Tiba</label>
                    <input type="time" name="arrival_time"
                           value="{{ old('arrival_time', $busSchedule->arrival_time ? \Carbon\Carbon::parse($busSchedule->arrival_time)->format('H:i') : '') }}"
                           class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                    @error('arrival_time') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga Tiket per Kursi (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" name="price_per_seat" value="{{ old('price_per_seat', (int) $busSchedule->price_per_seat) }}" min="0" step="1000"
                           class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                    @error('price_per_seat') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Status Jadwal <span class="text-rose-500">*</span></label>
                    <select name="status" class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                        <option value="scheduled" {{ old('status', $busSchedule->status) == 'scheduled' ? 'selected' : '' }}>Terjadwal (Scheduled)</option>
                        <option value="departed" {{ old('status', $busSchedule->status) == 'departed' ? 'selected' : '' }}>Sedang Berangkat (Departed)</option>
                        <option value="completed" {{ old('status', $busSchedule->status) == 'completed' ? 'selected' : '' }}>Selesai (Completed)</option>
                        <option value="cancelled" {{ old('status', $busSchedule->status) == 'cancelled' ? 'selected' : '' }}>Dibatalkan (Cancelled)</option>
                    </select>
                    @error('status') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                <a href="{{ route('admin.bus-schedules.index') }}"
                   class="px-4 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2 text-sm font-semibold text-slate-900 bg-amber-500 hover:bg-amber-600 rounded-lg">
                    Perbarui Jadwal
                </button>
            </div>
        </form>
    </div>
@endsection