<!-- Menggunakan kerangka utama dari layouts/public.blade.php -->
@extends('layouts.public')

<!-- Mengatur judul tab browser khusus halaman utama -->
@section('title', 'Lintang-Rental — Sewa Mobil & Tiket Bus Online')

@section('content')
    <!-- BAGIAN 1: HERO SECTION & FORM PENCARIAN JADWAL BUS -->
    <section id="cari-bus" class="bg-gradient-to-br from-slate-900 via-slate-900 to-slate-800 text-white py-16 px-4 sm:px-6 lg:px-8 border-b border-slate-800">
        <div class="max-w-7xl mx-auto">
            <!-- Judul Utama & Tagline -->
            <div class="max-w-3xl">
                <span class="inline-block px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs font-semibold mb-4 border border-amber-500/30">
                    Booking Tanpa Ribet &bull; Tanpa Perlu Login
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                    Perjalanan Nyaman Bersama <span class="text-amber-400">Lintang-Rental</span>
                </h1>
                <p class="mt-4 text-slate-300 text-sm sm:text-base leading-relaxed">
                    Pesan tiket bus antar kota dengan pemilihan kursi langsung atau sewa armada mobil terbaik sesuai kebutuhan perjalanan Anda.
                </p>
            </div>

            <!-- Kotak Form Filter Bus: Mengirim parameter GET ke route 'home' lalu otomatis scroll ke #hasil-bus -->
            <div class="mt-10 bg-white text-slate-800 rounded-2xl shadow-xl p-6 border border-slate-200">
                <form action="{{ route('home') }}#hasil-bus" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                    <!-- Dropdown Kota Asal -->
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1.5">Kota Asal</label>
                        <select name="origin" class="w-full rounded-xl border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                            <option value="">Semua Kota Asal</option>
                            @foreach($origins as $origin)
                                <option value="{{ $origin }}" {{ request('origin') === $origin ? 'selected' : '' }}>
                                    {{ $origin }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Dropdown Kota Tujuan -->
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1.5">Kota Tujuan</label>
                        <select name="destination" class="w-full rounded-xl border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                            <option value="">Semua Kota Tujuan</option>
                            @foreach($destinations as $destination)
                                <option value="{{ $destination }}" {{ request('destination') === $destination ? 'selected' : '' }}>
                                    {{ $destination }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Input Tanggal Berangkat (Minimal hari ini) -->
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1.5">Tanggal Berangkat</label>
                        <input type="date" name="departure_date" value="{{ request('departure_date') }}"
                               min="{{ date('Y-m-d') }}"
                               class="w-full rounded-xl border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                    </div>

                    <!-- Tombol Cari & Tombol Reset (Muncul hanya jika filter sedang aktif) -->
                    <div class="flex gap-2">
                        <button type="submit"
                                class="flex-1 py-2.5 px-5 bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-sm rounded-xl shadow transition">
                            Cari Jadwal Bus
                        </button>
                        @if(request()->hasAny(['origin', 'destination', 'departure_date']))
                            <a href="{{ route('home') }}#hasil-bus"
                               class="py-2.5 px-3.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm rounded-xl transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- BAGIAN 2: DAFTAR JADWAL KEBERANGKATAN BUS -->
    <section id="hasil-bus" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14">
        <!-- Header Section & Badge Total Jadwal -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-6">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-900">Jadwal Keberangkatan Bus</h2>
                <p class="text-sm text-slate-600 mt-1">Pilih rute perjalanan dan tentukan nomor kursi favorit Anda secara langsung.</p>
            </div>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-amber-100 text-amber-800 w-fit">
                {{ $busSchedules->count() }} Jadwal Tersedia
            </span>
        </div>

       <!-- Looping Kartu Jadwal Bus -->
        <div class="space-y-4">
            @forelse($busSchedules as $schedule)
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <!-- Kolom Kiri: Nama Bus, Rute Asal -> Tujuan, Jam Berangkat & Estimasi Jarak -->
                    <div class="space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-md bg-slate-900 text-amber-400 text-xs font-bold">
                                {{ $schedule->vehicle->name ?? 'Armada Bus' }}
                            </span>
                            <span class="text-xs text-slate-500">
                                Kapasitas {{ $schedule->vehicle->capacity ?? '-' }} Kursi
                            </span>
                        </div>

                        <div class="flex flex-wrap items-center gap-3 text-lg font-extrabold text-slate-900">
                            <span>{{ $schedule->route->origin ?? '-' }}</span>
                            <span class="text-amber-500">&rarr;</span>
                            <span>{{ $schedule->route->destination ?? '-' }}</span>
                        </div>

                        <div class="flex flex-wrap items-center gap-4 text-xs text-slate-600">
                            <span>
                                <strong>Berangkat:</strong> Setiap Hari, Pukul {{ \Carbon\Carbon::parse($schedule->departure_time)->format('H:i') }} WIB
                            </span>
                            @if($schedule->route)
                                <span>&bull; Jarak: ~{{ $schedule->route->distance_km }} km</span>
                                <span>&bull; Estimasi: {{ $schedule->route->duration_minutes }} menit</span>
                            @endif
                        </div>
                    </div>

                    <!-- Kolom Kanan: Tarif per Kursi & Tombol Lanjut ke Pemilihan Kursi -->
                    <div class="flex sm:items-center justify-between lg:justify-end gap-6 pt-4 lg:pt-0 border-t lg:border-t-0 border-slate-100">
                        <div class="lg:text-right">
                            <p class="text-xs text-slate-500">Harga per Kursi</p>
                            <p class="text-xl font-black text-slate-900">
                                Rp {{ number_format($schedule->price, 0, ',', '.') }}
                            </p>
                        </div>

                        <a href="{{ route('booking.bus', ['busSchedule' => $schedule->id, 'date' => request('departure_date', date('Y-m-d'))]) }}"
                           class="px-5 py-3 bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-sm rounded-xl shadow-sm transition whitespace-nowrap">
                            Pilih Kursi &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center">
                    <p class="text-slate-600 font-medium text-sm">Belum ada jadwal keberangkatan bus yang sesuai dengan filter pencarian Anda.</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- BAGIAN 3: KATALOG ARMADA SEWA MOBIL -->
    <section id="katalog-mobil" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
        <div class="mb-6">
            <h2 class="text-2xl font-extrabold text-slate-900">Katalog Armada Sewa Mobil</h2>
            <p class="text-sm text-slate-600 mt-1">Pilihan mobil terawat siap menemani perjalanan dinas, keluarga, maupun liburan Anda.</p>
        </div>

        <!-- Grid 3 Kolom Kartu Mobil -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($cars as $car)
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col justify-between">
                    <div>
                        <!-- Thumbnail Foto Armada + Badge Kategori -->
                        <div class="aspect-video bg-slate-100 relative overflow-hidden">
                            @if($car->image)
                                <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->name }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-400 text-xs font-medium">
                                    Foto Armada Belum Tersedia
                                </div>
                            @endif
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-slate-900/85 text-amber-400 text-xs font-semibold backdrop-blur-sm">
                                {{ $car->category->name ?? 'Sewa Mobil' }}
                            </span>
                        </div>

                        <!-- Informasi Spesifikasi Mobil -->
                        <div class="p-5">
                            <h3 class="text-lg font-bold text-slate-900">{{ $car->name }}</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Plat Nomor: {{ $car->plate_number }}</p>

                            <div class="mt-3 flex items-center gap-3 text-xs text-slate-600">
                                <span class="px-2.5 py-1 rounded-md bg-slate-100 font-medium">
                                    Kapasitas {{ $car->capacity }} Orang
                                </span>
                                <span class="px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 font-medium">
                                    Unit Siap Jalan
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Kartu: Tarif Harian & Tombol Sewa -->
                    <div class="px-5 pb-5 pt-3 border-t border-slate-100 flex items-center justify-between gap-4">
                        <div>
                            <p class="text-[11px] text-slate-500">Tarif Sewa / Hari</p>
                            <p class="text-lg font-black text-slate-900">
                                Rp {{ number_format($car->price_per_day, 0, ',', '.') }}
                            </p>
                        </div>

                        <a href="{{ route('booking.car', $car) }}"
                           class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-amber-400 font-bold text-xs rounded-xl transition">
                            Sewa Mobil &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500 text-sm">
                    Belum ada unit mobil sewaan yang tersedia saat ini.
                </div>
            @endforelse
        </div>
    </section>
@endsection