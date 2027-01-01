@extends('layouts.public')

@section('title', 'Lintang-Rental — Tiket Bus Pulau Jawa & Sewa Mobil Surabaya')

@section('content')
    @php
        $business = config('services.business', []);
        $waNumber = $business['whatsapp_number'] ?? '6283825265732';
        $waDisplay = $business['whatsapp_display'] ?? '0838-2526-5732';
        $waGeneralUrl = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode('Halo Admin Lintang-Rental, saya ingin bertanya mengenai layanan sewa mobil / tiket bus.');
        $poolAddress = $business['pool_address'] ?? 'Jl. Letjen Sutoyo (JPVH+5J4), Krajan Kulon, Waru — Area Terminal Purabaya (Bungurasih), Perbatasan Surabaya Selatan – Sidoarjo, Jawa Timur';
        $poolLat = $business['pool_lat'] ?? -7.357114;
        $poolLng = $business['pool_lng'] ?? 112.729093;
        $poolMapsUrl = $business['pool_maps_url'] ?? 'https://maps.app.goo.gl/NwZTaP69AHjS6C6V7';
    @endphp

    <!-- BAGIAN 1: HERO SECTION (#0B192C Deep Midnight Navy) -->
    <section id="cari-bus" class="relative bg-navy text-on-navy pt-10 pb-20 sm:pt-16 sm:pb-28 overflow-hidden">
        <!-- Latar Grid Geometris & Aksen Cyan Halus -->
        <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 1280 480" fill="none" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <defs>
                <radialGradient id="heroCyanGlow" cx="82%" cy="40%" r="48%">
                    <stop offset="0%" stop-color="#0284C7" stop-opacity="0.28"></stop>
                    <stop offset="100%" stop-color="#0B192C" stop-opacity="0"></stop>
                </radialGradient>
                <pattern id="heroRouteGrid" width="64" height="64" patternUnits="userSpaceOnUse">
                    <path d="M 64 0 L 0 0 0 64" stroke="#132A4A" stroke-width="1"></path>
                </pattern>
            </defs>
            <rect width="1280" height="480" fill="url(#heroRouteGrid)"></rect>
            <rect width="1280" height="480" fill="url(#heroCyanGlow)"></rect>
            <path d="M 740 390 C 870 320, 920 180, 1140 120" stroke="#0284C7" stroke-opacity="0.38" stroke-width="2" stroke-dasharray="6 6"></path>
            <circle cx="740" cy="390" r="5" fill="#0284C7" fill-opacity="0.7"></circle>
            <circle cx="1140" cy="120" r="6" fill="#F97316" fill-opacity="0.8"></circle>
        </svg>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl space-y-5">
                <!-- 2 Badge Wilayah Operasional -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-navy-elevated border border-electric-cyan/50 text-electric-cyan-soft text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-electric-cyan" aria-hidden="true"></span>
                        <span>Tiket Bus Antar-Kota &mdash; Khusus Rute Pulau Jawa</span>
                    </span>
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-navy-elevated border border-emerald-verified/50 text-emerald-verified-soft text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-emerald-verified" aria-hidden="true"></span>
                        <span>Sewa Mobil &mdash; Khusus Area Surabaya &amp; Sekitarnya</span>
                    </span>
                </div>

                <h1 class="font-headline font-extrabold text-[28px] sm:text-4xl lg:text-5xl tracking-tight leading-tight text-white">
                    Perjalanan Antar Kota &amp; Sewa Mobil Jadi Lebih Tenang
                </h1>

                <p class="text-on-navy-muted text-sm sm:text-base leading-relaxed max-w-2xl">
                    PO Lintang-Rental melayani perjalanan bus eksekutif di seluruh koridor Pulau Jawa dengan titik keberangkatan dan tujuan dinamis, serta layanan sewa mobil harian khusus area Kota Surabaya dan sekitarnya. Pemesanan langsung dengan verifikasi Kode Booking unik.
                </p>

                <!-- Tombol Navigasi Cepat Kategori Layanan -->
                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <button type="button"
                            @click="$dispatch('switch-service', 'bus'); document.getElementById('layanan-switcher')?.scrollIntoView({ behavior: 'smooth' })"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-control bg-electric-cyan hover:bg-electric-cyan-hover text-white font-semibold text-sm shadow-sm transition">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">directions_bus</span>
                        <span>Tiket Bus Pulau Jawa</span>
                    </button>
                    <button type="button"
                            @click="$dispatch('switch-service', 'car'); document.getElementById('layanan-switcher')?.scrollIntoView({ behavior: 'smooth' })"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-control bg-navy-elevated hover:bg-emerald-verified text-white hover:text-navy border border-emerald-verified/50 font-semibold text-sm shadow-sm transition">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">directions_car</span>
                        <span>Rental Mobil Surabaya</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- BAGIAN 2: PEMISAHAN INTERAKTIF LAYANAN (TIKET BUS VS RENTAL MOBIL) -->
    <div id="layanan-switcher"
         x-data="{
             activeService: '{{ request('layanan') === 'car' ? 'car' : 'bus' }}',
             init() {
                 if (window.location.hash === '#katalog-mobil') {
                     this.activeService = 'car';
                 }
                 window.addEventListener('switch-service', (e) => {
                     this.activeService = e.detail === 'car' ? 'car' : 'bus';
                 });
                 window.addEventListener('hashchange', () => {
                     if (window.location.hash === '#katalog-mobil') {
                         this.activeService = 'car';
                     } else if (window.location.hash === '#hasil-bus' || window.location.hash === '#cari-bus') {
                         this.activeService = 'bus';
                     }
                 });
             }
         }">

        <!-- Tab Switcher Kategori Layanan -->
        <section class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 sm:-mt-14">
            <div class="bg-surface rounded-card border border-border-crisp shadow-xl p-3 sm:p-4 mb-4 flex flex-col sm:flex-row gap-2.5">
                <button type="button"
                        @click="activeService = 'bus'"
                        :class="activeService === 'bus'
                            ? 'bg-navy text-white shadow-sm border-navy'
                            : 'bg-canvas text-on-surface-muted hover:text-on-surface border-border-crisp'"
                        class="flex-1 flex items-center justify-between gap-3 px-4 py-3.5 rounded-control border text-left transition">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg shrink-0"
                              :class="activeService === 'bus' ? 'bg-electric-cyan text-white' : 'bg-electric-cyan-soft text-on-electric-cyan-soft'">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">directions_bus</span>
                        </span>
                        <div class="min-w-0">
                            <span class="block font-headline font-bold text-sm sm:text-base truncate">Tiket Bus Antar-Kota</span>
                            <span class="block text-xs opacity-80 truncate">Koridor Pulau Jawa</span>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold tabular-nums shrink-0"
                          :class="activeService === 'bus' ? 'bg-white/15 text-white' : 'bg-white text-on-surface border border-border-crisp'">
                        {{ $busSchedules->count() }} Jadwal
                    </span>
                </button>

                <button type="button"
                        @click="activeService = 'car'"
                        :class="activeService === 'car'
                            ? 'bg-navy text-white shadow-sm border-navy'
                            : 'bg-canvas text-on-surface-muted hover:text-on-surface border-border-crisp'"
                        class="flex-1 flex items-center justify-between gap-3 px-4 py-3.5 rounded-control border text-left transition">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg shrink-0"
                              :class="activeService === 'car' ? 'bg-emerald-verified text-navy' : 'bg-emerald-verified-soft text-on-emerald-verified-soft'">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">directions_car</span>
                        </span>
                        <div class="min-w-0">
                            <span class="block font-headline font-bold text-sm sm:text-base truncate">Rental Mobil Harian</span>
                            <span class="block text-xs opacity-80 truncate">Khusus Area Surabaya</span>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold tabular-nums shrink-0"
                          :class="activeService === 'car' ? 'bg-white/15 text-white' : 'bg-white text-on-surface border border-border-crisp'">
                        {{ $cars->count() }} Unit
                    </span>
                </button>
            </div>

            <!-- FLOATING WIDGET PENCARIAN JADWAL BUS (Hanya saat Tab Bus aktif) -->
            <div x-show="activeService === 'bus'" x-transition.opacity.duration.150ms
                 class="bg-surface rounded-card border border-border-crisp shadow-xl p-4 sm:p-6">
                <form action="{{ route('home') }}#hasil-bus" method="GET"
                      class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                    <input type="hidden" name="layanan" value="bus">

                <!-- Kota Asal -->
                <label class="flex flex-col gap-1.5 min-w-0">
                    <span class="text-xs font-semibold text-on-surface uppercase tracking-wide">Kota Asal / Terminal</span>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined text-[20px] text-electric-cyan-hover absolute left-3.5 pointer-events-none" aria-hidden="true">trip_origin</span>
                        <select name="origin"
                                class="w-full rounded-control border-border-crisp bg-surface pl-11 pr-8 py-3 text-sm text-on-surface focus:border-electric-cyan focus:ring-2 focus:ring-electric-cyan-soft">
                            <option value="">Semua Kota Asal (Pulau Jawa)</option>
                            @foreach($origins as $origin)
                                <option value="{{ $origin }}" {{ request('origin') === $origin ? 'selected' : '' }}>
                                    {{ $origin }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </label>

                <!-- Kota Tujuan -->
                <label class="flex flex-col gap-1.5 min-w-0">
                    <span class="text-xs font-semibold text-on-surface uppercase tracking-wide">Kota Tujuan</span>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined text-[20px] text-vibrant-orange absolute left-3.5 pointer-events-none" aria-hidden="true">location_on</span>
                        <select name="destination"
                                class="w-full rounded-control border-border-crisp bg-surface pl-11 pr-8 py-3 text-sm text-on-surface focus:border-electric-cyan focus:ring-2 focus:ring-electric-cyan-soft">
                            <option value="">Semua Kota Tujuan</option>
                            @foreach($destinations as $destination)
                                <option value="{{ $destination }}" {{ request('destination') === $destination ? 'selected' : '' }}>
                                    {{ $destination }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </label>

                <!-- Tanggal Berangkat -->
                <label class="flex flex-col gap-1.5 min-w-0">
                    <span class="text-xs font-semibold text-on-surface uppercase tracking-wide">Tanggal Berangkat</span>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined text-[20px] text-on-surface-muted absolute left-3.5 pointer-events-none" aria-hidden="true">calendar_today</span>
                        <input type="date"
                               name="departure_date"
                               value="{{ request('departure_date') }}"
                               min="{{ date('Y-m-d') }}"
                               class="w-full rounded-control border-border-crisp bg-surface pl-11 pr-4 py-3 text-sm text-on-surface tabular-nums focus:border-electric-cyan focus:ring-2 focus:ring-electric-cyan-soft">
                    </div>
                </label>

                <!-- Tombol Cari & Reset -->
                <div class="flex flex-col sm:flex-row gap-2 min-w-0">
                    <button type="submit"
                            class="flex-1 h-[46px] inline-flex items-center justify-center gap-2 px-5 bg-electric-cyan hover:bg-electric-cyan-hover text-white font-semibold text-sm rounded-control shadow-sm transition whitespace-nowrap">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">search</span>
                        <span>Cari Jadwal Bus</span>
                    </button>
                    @if(request()->hasAny(['origin', 'destination', 'departure_date']))
                        <a href="{{ route('home', ['layanan' => 'bus']) }}#hasil-bus"
                           class="h-[46px] inline-flex items-center justify-center px-3.5 rounded-control bg-slate-100 hover:bg-slate-200 text-on-surface-muted text-sm font-semibold transition whitespace-nowrap">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
            </div>
        </section>

    <!-- BAGIAN 3: TRUST HIGHLIGHTS STRIP -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-10 pb-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="bg-surface rounded-card border border-border-crisp shadow-card p-5 flex items-center gap-4">
                <span class="inline-flex items-center justify-center w-11 h-11 rounded-control bg-electric-cyan-soft text-on-electric-cyan-soft shrink-0">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">verified_user</span>
                </span>
                <div>
                    <h2 class="font-headline font-bold text-sm sm:text-base text-on-surface">Armada Terawat &amp; AC Dingin</h2>
                    <p class="text-xs sm:text-sm text-on-surface-muted">Inspeksi rutin di Pool Pusat Waru sebelum jalan</p>
                </div>
            </div>

            <div class="bg-surface rounded-card border border-border-crisp shadow-card p-5 flex items-center gap-4">
                <span class="inline-flex items-center justify-center w-11 h-11 rounded-control shrink-0 transition"
                      :class="activeService === 'car' ? 'bg-emerald-verified-soft text-on-emerald-verified-soft' : 'bg-electric-cyan-soft text-on-electric-cyan-soft'">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true"
                          x-text="activeService === 'car' ? 'directions_car' : 'event_seat'">event_seat</span>
                </span>
                <div>
                    <h2 class="font-headline font-bold text-sm sm:text-base text-on-surface"
                        x-text="activeService === 'car' ? 'Antar-Jemput Area Surabaya' : 'Pilih Kursi Langsung di Layar'">Pilih Kursi Langsung di Layar</h2>
                    <p class="text-xs sm:text-sm text-on-surface-muted"
                       x-text="activeService === 'car' ? 'Bisa ambil di Pool Waru atau diantar langsung ke lokasi dalam kota Surabaya' : 'Denah kabin 2-2 interaktif sesuai posisi asli'">Denah kabin 2-2 interaktif sesuai posisi asli</p>
                </div>
            </div>

            <div class="bg-surface rounded-card border border-border-crisp shadow-card p-5 flex items-center gap-4 sm:col-span-2 lg:col-span-1">
                <span class="inline-flex items-center justify-center w-11 h-11 rounded-control bg-emerald-verified-soft text-on-emerald-verified-soft shrink-0">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">qr_code_2</span>
                </span>
                <div>
                    <h2 class="font-headline font-bold text-sm sm:text-base text-on-surface">E-Ticket Digital &amp; Verifikasi</h2>
                    <p class="text-xs sm:text-sm text-on-surface-muted">Lacak status pesanan kapan saja pakai Kode Booking</p>
                </div>
            </div>
        </div>
    </section>

    <!-- BAGIAN 4: JADWAL KEBERANGKATAN BUS (BOARDING-PASS CARDS) -->
    <section id="hasil-bus"
             x-show="activeService === 'bus'"
             x-transition.opacity.duration.150ms
             class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
            <div>
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-electric-cyan-hover mb-1">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">directions_bus</span>
                    <span>Layanan Bus Eksekutif &amp; Pariwisata &mdash; Khusus Rute Pulau Jawa</span>
                </span>
                <h2 class="font-headline font-extrabold text-2xl sm:text-3xl text-on-surface">Jadwal Keberangkatan Bus</h2>
                <p class="text-sm text-on-surface-muted mt-1">Titik keberangkatan, terminal naik, dan tujuan mengikuti jadwal aktif di koridor Pulau Jawa.</p>
            </div>
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3.5 py-1.5 rounded-full bg-electric-cyan-soft text-on-electric-cyan-soft w-fit tabular-nums">
                {{ $busSchedules->count() }} Jadwal Tersedia
            </span>
        </div>

        <div class="space-y-4">
            @forelse($busSchedules as $schedule)
                @php
                    $capacity = (int) ($schedule->vehicle->capacity ?? 0);
                    $bookedCount = (int) ($schedule->booking_seats_count ?? 0);
                    $remainingSeats = max(0, $capacity - $bookedCount);
                    $facilities = is_array($schedule->vehicle->facilities ?? null) ? array_slice($schedule->vehicle->facilities, 0, 3) : [];
                @endphp
                <article class="relative bg-surface rounded-card border border-border-crisp shadow-card hover:shadow-md transition grid grid-cols-1 lg:grid-cols-12 overflow-hidden">
                    <!-- Sisi Kiri: Info Armada & Rute -->
                    <div class="lg:col-span-8 p-5 sm:p-6 flex flex-col justify-between gap-4 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-3 py-1 rounded-lg bg-navy text-white text-xs font-bold">
                                {{ $schedule->vehicle->name ?? 'Armada Bus' }}
                            </span>
                            <span class="px-3 py-1 rounded-lg bg-canvas border border-border-crisp text-on-surface-muted text-xs font-semibold tabular-nums">
                                {{ $capacity > 0 ? $capacity . ' Kursi' : '-' }}
                                @if($facilities)
                                    &bull; {{ implode(' • ', $facilities) }}
                                @endif
                            </span>
                            @if($remainingSeats > 0)
                                <span class="px-2.5 py-1 rounded-full bg-emerald-verified-soft text-on-emerald-verified-soft text-xs font-semibold tabular-nums">
                                    Sisa {{ $remainingSeats }} kursi
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full bg-vibrant-orange-soft text-on-vibrant-orange-soft text-xs font-semibold">
                                    Kursi Penuh
                                </span>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                            <h3 class="font-headline font-bold text-lg sm:text-xl text-on-surface">
                                {{ $schedule->route->origin ?? '-' }}
                                <span class="text-electric-cyan mx-1">&rarr;</span>
                                {{ $schedule->route->destination ?? '-' }}
                            </h3>
                        </div>

                        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs sm:text-sm text-on-surface-muted tabular-nums">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[18px] text-electric-cyan-hover" aria-hidden="true">schedule</span>
                                <span>
                                    <strong class="text-on-surface">{{ $schedule->departure_date->translatedFormat('d M Y') }}</strong>,
                                    Pukul {{ \Carbon\Carbon::parse($schedule->departure_time)->format('H:i') }} WIB
                                    @if($schedule->arrival_time)
                                        (Tiba {{ \Carbon\Carbon::parse($schedule->arrival_time)->format('H:i') }})
                                    @endif
                                </span>
                            </span>
                            @if($schedule->route && ($schedule->route->distance_km || $schedule->route->estimated_duration))
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[18px] text-on-surface-muted" aria-hidden="true">route</span>
                                    <span>
                                        @if($schedule->route->distance_km)
                                            Jarak ~{{ $schedule->route->distance_km }} km
                                        @endif
                                        @if($schedule->route->distance_km && $schedule->route->estimated_duration)
                                            &bull;
                                        @endif
                                        @if($schedule->route->estimated_duration)
                                            Estimasi {{ $schedule->route->estimated_duration }}
                                        @endif
                                    </span>
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Sisi Kanan: Potongan Boarding Pass (Harga & CTA) -->
                    <div class="lg:col-span-4 relative border-t lg:border-t-0 lg:border-l border-dashed border-border-seat bg-canvas/60 p-5 sm:p-6 flex flex-col sm:flex-row lg:flex-col items-stretch sm:items-center lg:items-end justify-between gap-3 sm:gap-4 min-w-0">
                        <span class="hidden lg:block absolute -top-3 -left-3 w-6 h-6 rounded-full bg-canvas border border-border-crisp" aria-hidden="true"></span>
                        <span class="hidden lg:block absolute -bottom-3 -left-3 w-6 h-6 rounded-full bg-canvas border border-border-crisp" aria-hidden="true"></span>

                        <div class="lg:text-right">
                            <span class="block text-xs font-medium text-on-surface-muted">Harga per Kursi</span>
                            <span class="block font-headline font-extrabold text-xl sm:text-2xl text-on-surface tabular-nums mt-0.5">
                                Rp {{ number_format($schedule->price_per_seat, 0, ',', '.') }}
                            </span>
                        </div>

                        <a href="{{ route('booking.bus', $schedule) }}"
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-5 py-3 rounded-control bg-electric-cyan hover:bg-electric-cyan-hover text-white font-semibold text-sm shadow-sm transition whitespace-nowrap">
                            <span>Pilih Kursi</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>
            @empty
                <div class="bg-surface rounded-card border border-border-crisp shadow-card p-10 text-center space-y-2">
                    <span class="material-symbols-outlined text-[36px] text-on-surface-subtle" aria-hidden="true">event_busy</span>
                    <p class="text-on-surface font-semibold text-sm">Belum ada jadwal keberangkatan bus yang sesuai filter Anda.</p>
                    <p class="text-xs text-on-surface-muted">Coba ubah kata kunci kota/tanggal atau hubungi Admin via WhatsApp untuk informasi jadwal terbaru.</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- BAGIAN 5: KATALOG ARMADA SEWA MOBIL (KHUSUS SURABAYA) -->
    <section id="katalog-mobil"
             x-show="activeService === 'car'"
             x-transition.opacity.duration.150ms
             style="display: none;"
             class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
            <div>
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-verified mb-1">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">directions_car</span>
                    <span>Khusus Sewa Mobil Area Surabaya &amp; Sekitarnya</span>
                </span>
                <h2 class="font-headline font-extrabold text-2xl sm:text-3xl text-on-surface">Katalog Armada Sewa Mobil</h2>
                <p class="text-sm text-on-surface-muted mt-1">Tersedia opsi Ambil di Garasi Pusat Waru atau layanan antar-jemput area Kota Surabaya &amp; Bandara Juanda.</p>
            </div>
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3.5 py-1.5 rounded-full bg-emerald-verified-soft text-on-emerald-verified-soft w-fit tabular-nums">
                {{ $cars->count() }} Unit Siap Jalan
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($cars as $car)
                @php
                    $carFacilities = is_array($car->facilities ?? null) ? array_slice($car->facilities, 0, 2) : [];
                    $carPhotoUrl = $car->photo ? \Illuminate\Support\Facades\Storage::url($car->photo) : null;
                @endphp
                <article class="bg-surface rounded-card border border-border-crisp shadow-card hover:shadow-md transition overflow-hidden flex flex-col justify-between">
                    <div>
                        <!-- Thumbnail Foto Mobil -->
                        <div class="aspect-video bg-slate-100 relative overflow-hidden">
                            @if($carPhotoUrl)
                                <img src="{{ $carPhotoUrl }}"
                                     alt="{{ $car->name }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover"
                                     onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
                                <div class="hidden w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200 text-on-surface-subtle gap-1">
                                    <span class="material-symbols-outlined text-[40px]" aria-hidden="true">directions_car</span>
                                    <span class="text-xs font-medium">Foto Unit Segera Diperbarui</span>
                                </div>
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200 text-on-surface-subtle gap-1">
                                    <span class="material-symbols-outlined text-[40px]" aria-hidden="true">directions_car</span>
                                    <span class="text-xs font-medium">Foto Unit Segera Diperbarui</span>
                                </div>
                            @endif

                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-navy/90 text-white text-xs font-semibold backdrop-blur-sm">
                                {{ $car->category->name ?? 'Sewa Mobil' }}
                            </span>
                            <span class="absolute top-3 right-3 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-verified-soft text-on-emerald-verified-soft text-xs font-semibold shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-verified" aria-hidden="true"></span>
                                <span>Unit Siap Jalan</span>
                            </span>
                        </div>

                        <!-- Detail Spesifikasi -->
                        <div class="p-5">
                            <h3 class="font-headline font-bold text-lg text-on-surface">{{ $car->name }}</h3>
                            <p class="text-xs text-on-surface-muted mt-0.5 tabular-nums">Plat Nomor: {{ $car->plate_number }}</p>

                            <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-on-surface-muted">
                                <span class="px-2.5 py-1 rounded-lg bg-canvas border border-border-crisp font-medium tabular-nums">
                                    Kapasitas {{ $car->capacity }} Orang
                                </span>
                                @foreach($carFacilities as $facility)
                                    <span class="px-2.5 py-1 rounded-lg bg-canvas border border-border-crisp font-medium">
                                        {{ $facility }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Footer Kartu -->
                    <div class="px-5 pb-5 pt-3.5 border-t border-border-crisp flex items-center justify-between gap-4">
                        <div>
                            <span class="block text-[11px] font-medium text-on-surface-muted">Tarif Sewa / Hari</span>
                            <span class="block font-headline font-extrabold text-lg text-on-surface tabular-nums">
                                Rp {{ number_format($car->price_per_day, 0, ',', '.') }}
                            </span>
                        </div>

                        <a href="{{ route('booking.car', $car) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-electric-cyan hover:bg-electric-cyan-hover text-white font-semibold text-xs sm:text-sm rounded-control shadow-sm transition whitespace-nowrap">
                            <span>Sewa Mobil</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full bg-surface rounded-card border border-border-crisp shadow-card p-10 text-center space-y-2">
                    <span class="material-symbols-outlined text-[36px] text-on-surface-subtle" aria-hidden="true">no_crash</span>
                    <p class="text-on-surface font-semibold text-sm">Belum ada unit mobil sewaan yang tersedia saat ini.</p>
                </div>
            @endforelse
        </div>
    </section>
    </div>

    <!-- BAGIAN 6: LOKASI POOL PUSAT WARU / TERMINAL PURABAYA + MINI MAP LEAFLET -->
    <section id="lokasi-pool" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
        <div class="bg-surface rounded-card border border-border-crisp shadow-card overflow-hidden grid grid-cols-1 lg:grid-cols-12">
            <!-- Kolom Kiri: Profil & Ketentuan Layanan -->
            <div class="lg:col-span-6 p-6 sm:p-8 flex flex-col justify-center gap-5">
                <span class="self-start inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-electric-cyan-soft text-on-electric-cyan-soft text-xs font-semibold">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">apartment</span>
                    <span>Pool Pusat &amp; Kantor Operasional</span>
                </span>

                <div>
                    <h2 class="font-headline font-extrabold text-2xl sm:text-3xl text-on-surface">
                        Markas Utama Waru &amp; Terminal Purabaya
                    </h2>
                    <p class="text-sm text-on-surface-muted leading-relaxed mt-2">
                        Seluruh perawatan armada bus, garasi mobil sewaan, dan titik serah terima utama Lintang-Rental berpusat di perbatasan Surabaya Selatan &ndash; Sidoarjo untuk akses mudah ke jalur Tol Trans-Jawa maupun Bandara Juanda.
                    </p>
                </div>

                <ul class="space-y-2.5 text-sm text-on-surface-muted">
                    <li class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[18px] text-emerald-verified mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                        <span>Rute bus antar-kota fleksibel di seluruh koridor <strong>Pulau Jawa</strong> (Jatim, Jateng, DIY, Jabar, DKI Jakarta, Banten).</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[18px] text-emerald-verified mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                        <span>Sewa mobil harian khusus area <strong>Kota Surabaya</strong> (termasuk Waru, Purabaya &amp; Bandara Juanda).</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[18px] text-emerald-verified mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                        <span>Pemesanan langsung dengan verifikasi Kode Booking unik &amp; dukungan WhatsApp CS 24 Jam.</span>
                    </li>
                </ul>

                <div class="pt-2 flex flex-col sm:flex-row gap-3">
                    <a href="{{ $poolMapsUrl }}" target="_blank" rel="noopener noreferrer"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-control bg-electric-cyan hover:bg-electric-cyan-hover text-white font-semibold text-sm shadow-sm transition whitespace-nowrap">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">map</span>
                        <span>Buka di Google Maps ↗</span>
                    </a>
                    <a href="{{ $waGeneralUrl }}" target="_blank" rel="noopener noreferrer"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-control bg-emerald-verified hover:opacity-90 text-navy font-bold text-sm shadow-sm transition whitespace-nowrap">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
                        <span class="tabular-nums">WhatsApp {{ $waDisplay }}</span>
                    </a>
                </div>
            </div>

            <!-- Kolom Kanan: Mini Map Leaflet & Info Koordinat -->
            <div class="lg:col-span-6 bg-canvas border-t lg:border-t-0 lg:border-l border-border-crisp p-4 sm:p-6 flex flex-col gap-4 min-w-0">
                <div class="flex items-start sm:items-center justify-between gap-2">
                    <div class="min-w-0">
                        <h3 class="font-headline font-bold text-base text-on-surface">Pool Pusat Surabaya Selatan</h3>
                        <p class="text-xs text-on-surface-muted">Area Terminal Purabaya (Bungurasih), Waru</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-verified-soft text-on-emerald-verified-soft text-xs font-semibold shrink-0">
                        <span class="w-2 h-2 rounded-full bg-emerald-verified" aria-hidden="true"></span>
                        <span>Buka 24 Jam</span>
                    </span>
                </div>

                <!-- Kontainer Peta Mini Leaflet -->
                <div id="poolMiniMap"
                     data-lat="{{ $poolLat }}"
                     data-lng="{{ $poolLng }}"
                     data-maps-url="{{ $poolMapsUrl }}"
                     class="relative isolate z-0 w-full h-56 sm:h-64 lg:h-72 rounded-control border border-border-crisp overflow-hidden bg-slate-100"
                     aria-label="Peta lokasi Pool Pusat Lintang-Rental di Waru, Surabaya Selatan"></div>

                <div class="bg-surface rounded-control border border-border-crisp p-3.5 space-y-1.5 text-xs">
                    <p class="text-on-surface leading-relaxed">
                        <strong class="font-semibold">Alamat Lengkap:</strong> {{ $poolAddress }}
                    </p>
                    <p class="text-on-surface-muted flex items-center justify-between gap-2 pt-1 border-t border-border-crisp">
                        <span class="inline-flex items-center gap-1 font-medium">
                            <span class="material-symbols-outlined text-[15px] text-electric-cyan-hover" aria-hidden="true">my_location</span>
                            <span>Koordinat GPS</span>
                        </span>
                        <span class="font-semibold text-on-surface tabular-nums">{{ $poolLat }}, {{ $poolLng }}</span>
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mapEl = document.getElementById('poolMiniMap');
            if (!mapEl || typeof L === 'undefined') return;

            const lat = parseFloat(mapEl.dataset.lat);
            const lng = parseFloat(mapEl.dataset.lng);
            const mapsUrl = mapEl.dataset.mapsUrl || '#';

            if (Number.isNaN(lat) || Number.isNaN(lng)) return;

            const map = L.map('poolMiniMap', {
                center: [lat, lng],
                zoom: 15,
                scrollWheelZoom: false
            });

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            L.marker([lat, lng])
                .addTo(map)
                .bindPopup(
                    '<strong>Pool Pusat Lintang-Rental</strong><br>' +
                    'Waru &mdash; Area Terminal Purabaya<br>' +
                    '<a href="' + mapsUrl + '" target="_blank" rel="noopener noreferrer" style="color:#0284C7;font-weight:600;">Buka Google Maps &nearr;</a>'
                )
                .openPopup();
        });
    </script>
@endpush
