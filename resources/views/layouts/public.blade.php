@php
    $business = config('services.business', []);
    $waNumber = $business['whatsapp_number'] ?? '6283825265732';
    $waDisplay = $business['whatsapp_display'] ?? '0838-2526-5732';
    $waGeneralMessage = 'Halo Admin Lintang-Rental, saya ingin bertanya mengenai layanan sewa mobil / tiket bus.';
    $waGeneralUrl = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($waGeneralMessage);
    $poolAddress = $business['pool_address'] ?? 'Jl. Letjen Sutoyo (JPVH+5J4), Krajan Kulon, Waru — Area Terminal Purabaya (Bungurasih), Perbatasan Surabaya Selatan – Sidoarjo, Jawa Timur';
    $poolLat = $business['pool_lat'] ?? -7.357114;
    $poolLng = $business['pool_lng'] ?? 112.729093;
    $poolMapsUrl = $business['pool_maps_url'] ?? 'https://maps.app.goo.gl/NwZTaP69AHjS6C6V7';
    $logoAsset = asset($business['logo_path'] ?? 'images/lintangrental-logo.png');
    $adminPortalUrl = auth()->check()
        ? route('admin.dashboard')
        : (\Illuminate\Support\Facades\Route::has('login') ? route('login') : url('/login'));
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth overflow-x-clip">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Lintang-Rental — Tiket Bus Pulau Jawa & Sewa Mobil Surabaya')</title>

    <!-- Google Fonts: Plus Jakarta Sans & Inter + Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    <!-- Aset Tailwind CSS & Alpine.js via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Leaflet.js CSS & JS untuk Peta Rute OSRM & Lokasi Pool -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Google reCAPTCHA v2 API (otomatis dimuat saat halaman turunan mengaktifkannya & site key tersedia) -->
    @hasSection('load_recaptcha')
        @if(filled(config('services.recaptcha.site_key')))
            <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        @endif
    @endif

    @stack('head')
</head>
<body class="bg-canvas text-on-canvas font-body antialiased flex flex-col min-h-screen overflow-x-clip" x-data="{ mobileMenuOpen: false }">

    <!-- STICKY TOP NAVBAR (#0B192C Deep Midnight Navy) -->
    <header class="sticky top-0 z-40 bg-navy text-on-navy border-b border-navy-elevated shadow-sm">
        <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 h-16 sm:h-[72px] flex items-center justify-between gap-2 sm:gap-4">

            <!-- Logo Resmi (tanpa teks duplikat di sebelah gambar logo) -->
            <a href="{{ route('home') }}"
               aria-label="Beranda Lintang-Rental"
               class="bg-white px-2.5 sm:px-3 py-1.5 rounded-xl shadow-sm inline-flex items-center shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-electric-cyan">
                <img src="{{ $logoAsset }}" alt="Logo Lintang-Rental" class="h-8 sm:h-10 w-auto object-contain">
            </a>

            <!-- Navigasi Utama (Desktop lg+) -->
            <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-7 text-sm font-semibold">
                <a href="{{ route('home') }}"
                   class="py-1 transition whitespace-nowrap {{ request()->routeIs('home') ? 'text-white border-b-2 border-electric-cyan' : 'text-on-navy-muted hover:text-white' }}">
                    Beranda
                </a>
                <a href="{{ route('home', ['layanan' => 'bus']) }}#hasil-bus"
                   @if(request()->routeIs('home')) @click.prevent="$dispatch('switch-service', 'bus'); document.getElementById('layanan-switcher')?.scrollIntoView({ behavior: 'smooth' })" @endif
                   class="py-1 text-on-navy-muted hover:text-white transition whitespace-nowrap">
                    Tiket Bus
                </a>
                <a href="{{ route('home', ['layanan' => 'car']) }}#katalog-mobil"
                   @if(request()->routeIs('home')) @click.prevent="$dispatch('switch-service', 'car'); document.getElementById('layanan-switcher')?.scrollIntoView({ behavior: 'smooth' })" @endif
                   class="py-1 text-on-navy-muted hover:text-white transition whitespace-nowrap">
                    Sewa Mobil
                </a>
                <a href="{{ route('home') }}#lokasi-pool"
                   class="py-1 text-on-navy-muted hover:text-white transition whitespace-nowrap">
                    Lokasi Pool
                </a>
            </nav>

            <!-- Tombol Aksi Kanan -->
            <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                <a href="{{ $waGeneralUrl }}" target="_blank" rel="noopener noreferrer"
                   title="Konsultasi WhatsApp {{ $waDisplay }}"
                   class="hidden xl:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-control border border-emerald-verified/40 bg-emerald-verified/15 hover:bg-emerald-verified text-emerald-verified-soft hover:text-navy text-xs font-semibold transition whitespace-nowrap">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
                    <span class="tabular-nums">{{ $waDisplay }}</span>
                </a>

                <a href="{{ route('booking.track') }}"
                   class="inline-flex items-center gap-1.5 px-3 sm:px-4 py-1.5 sm:py-2 rounded-full bg-vibrant-orange hover:opacity-90 text-navy text-xs sm:text-sm font-bold shadow-sm transition whitespace-nowrap">
                    <span class="material-symbols-outlined text-[16px] sm:text-[17px]" aria-hidden="true">confirmation_number</span>
                    <span>Lacak<span class="hidden sm:inline"> Pesanan</span></span>
                </a>

                @auth
                    <a href="{{ route('admin.dashboard') }}"
                       class="hidden sm:inline-flex items-center px-3 py-2 rounded-control border border-navy-elevated bg-navy-elevated hover:border-electric-cyan text-xs font-semibold text-on-navy-muted hover:text-white transition whitespace-nowrap">
                        Admin
                    </a>
                @endauth

                <!-- Tombol Menu Mobile & Tablet -->
                <button type="button"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        :aria-expanded="mobileMenuOpen.toString()"
                        aria-controls="mobileNavDrawer"
                        aria-label="Buka menu navigasi"
                        class="lg:hidden inline-flex items-center justify-center p-2 rounded-control border border-navy-elevated text-on-navy-muted hover:text-white hover:bg-navy-elevated transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-electric-cyan">
                    <span class="material-symbols-outlined text-[22px]" x-text="mobileMenuOpen ? 'close' : 'menu'">menu</span>
                </button>
            </div>
        </div>

        <!-- Drawer Menu Mobile & Tablet -->
        <div id="mobileNavDrawer"
             x-show="mobileMenuOpen"
             x-transition.opacity.duration.150ms
             @click.outside="mobileMenuOpen = false"
             style="display: none;"
             class="lg:hidden bg-navy-elevated border-t border-slate-700/60 px-4 py-4 space-y-2 text-sm shadow-lg">
            <a href="{{ route('home') }}" @click="mobileMenuOpen = false"
               class="block px-3 py-2.5 rounded-lg font-semibold {{ request()->routeIs('home') ? 'bg-navy text-white' : 'text-on-navy-muted hover:text-white hover:bg-navy/60' }}">
                Beranda
            </a>
            <a href="{{ route('home', ['layanan' => 'bus']) }}#hasil-bus" @click="mobileMenuOpen = false; @if(request()->routeIs('home')) $dispatch('switch-service', 'bus'); @endif"
               class="block px-3 py-2.5 rounded-lg font-semibold text-on-navy-muted hover:text-white hover:bg-navy/60">
                Tiket Bus Pulau Jawa
            </a>
            <a href="{{ route('home', ['layanan' => 'car']) }}#katalog-mobil" @click="mobileMenuOpen = false; @if(request()->routeIs('home')) $dispatch('switch-service', 'car'); @endif"
               class="block px-3 py-2.5 rounded-lg font-semibold text-on-navy-muted hover:text-white hover:bg-navy/60">
                Sewa Mobil Surabaya
            </a>
            <a href="{{ route('home') }}#lokasi-pool" @click="mobileMenuOpen = false"
               class="block px-3 py-2.5 rounded-lg font-semibold text-on-navy-muted hover:text-white hover:bg-navy/60">
                Lokasi Pool Pusat
            </a>
            <a href="{{ route('booking.track') }}" @click="mobileMenuOpen = false"
               class="block px-3 py-2.5 rounded-lg font-semibold text-on-navy-muted hover:text-white hover:bg-navy/60">
                Lacak Pesanan &amp; E-Ticket
            </a>
            <div class="pt-2 border-t border-slate-700/60 flex flex-col gap-2">
                <a href="{{ $waGeneralUrl }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-control bg-emerald-verified text-navy font-bold text-xs">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
                    <span class="tabular-nums">WhatsApp Admin: {{ $waDisplay }}</span>
                </a>
                @auth
                    <a href="{{ route('admin.dashboard') }}"
                       class="inline-flex items-center justify-center px-4 py-2 rounded-control border border-slate-600 text-on-navy-muted text-xs font-semibold">
                        Buka Panel Admin
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="flex-1 w-full overflow-x-clip">
        @yield('content')
    </main>

    <!-- FOOTER (#0B192C Deep Midnight Navy) -->
    <footer class="bg-navy text-on-navy border-t border-navy-elevated mt-14 sm:mt-16 overflow-x-clip">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">

            <!-- Kolom 1: Logo & Lokasi Markas Utama -->
            <div class="flex flex-col gap-3.5 min-w-0 md:col-span-2 lg:col-span-1">
                <a href="{{ route('home') }}"
                   aria-label="Beranda Lintang-Rental"
                   class="self-start bg-white px-3 py-1.5 rounded-xl shadow-sm inline-flex items-center">
                    <img src="{{ $logoAsset }}" alt="Logo Lintang-Rental" class="h-9 sm:h-10 w-auto object-contain">
                </a>

                <p class="text-sm text-on-navy-muted leading-relaxed max-w-md">
                    Layanan pemesanan tiket bus antar-kota khusus koridor Pulau Jawa dan sewa mobil harian area Surabaya &amp; sekitarnya dengan pemesanan langsung dan verifikasi Kode Booking.
                </p>

                <div class="text-xs text-on-navy-muted leading-relaxed space-y-1.5 pt-1">
                    <p>
                        <strong class="text-white">Markas Utama &amp; Pool Pusat:</strong><br>
                        {{ $poolAddress }}
                    </p>
                    <p class="tabular-nums text-slate-400">
                        Koordinat GPS: {{ $poolLat }}, {{ $poolLng }}
                    </p>
                    <a href="{{ $poolMapsUrl }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1 text-electric-cyan-soft hover:underline font-semibold pt-0.5">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">map</span>
                        <span>Buka Lokasi Pool di Google Maps ↗</span>
                    </a>
                </div>
            </div>

            <!-- Kolom 2: Navigasi Cepat -->
            <div class="flex flex-col gap-2.5 text-sm min-w-0">
                <h3 class="font-headline font-bold text-white text-base mb-1">Navigasi Cepat</h3>
                <a href="{{ route('home') }}" class="text-on-navy-muted hover:text-white transition">Beranda</a>
                <a href="{{ route('home', ['layanan' => 'bus']) }}#hasil-bus" class="text-on-navy-muted hover:text-white transition">Jadwal Tiket Bus (Pulau Jawa)</a>
                <a href="{{ route('home', ['layanan' => 'car']) }}#katalog-mobil" class="text-on-navy-muted hover:text-white transition">Katalog Sewa Mobil (Surabaya)</a>
                <a href="{{ route('booking.track') }}" class="text-on-navy-muted hover:text-white transition">Cek Status &amp; E-Ticket</a>
                <a href="{{ route('home') }}#lokasi-pool" class="text-on-navy-muted hover:text-white transition">Lokasi Pool &amp; Garasi Pusat</a>
            </div>

            <!-- Kolom 3: Metode Pembayaran & WhatsApp Resmi -->
            <div class="flex flex-col gap-3 min-w-0">
                <h3 class="font-headline font-bold text-white text-base">Pembayaran &amp; Bantuan</h3>
                <p class="text-xs text-on-navy-muted leading-relaxed">
                    Mendukung pembayaran otomatis melalui Midtrans Snap Sandbox (VA, QRIS, E-Wallet) maupun transfer bank manual dengan unggah bukti bayar.
                </p>
                <div class="flex flex-wrap gap-2">
                    <span class="px-3 py-1 rounded-lg bg-navy-elevated border border-slate-700/60 text-xs font-semibold text-white">Midtrans Snap</span>
                    <span class="px-3 py-1 rounded-lg bg-navy-elevated border border-slate-700/60 text-xs font-semibold text-white">Transfer BCA</span>
                    <span class="px-3 py-1 rounded-lg bg-navy-elevated border border-slate-700/60 text-xs font-semibold text-white">Mandiri</span>
                    <span class="px-3 py-1 rounded-lg bg-navy-elevated border border-slate-700/60 text-xs font-semibold text-white">QRIS</span>
                </div>

                <a href="{{ $waGeneralUrl }}" target="_blank" rel="noopener noreferrer"
                   class="mt-2 self-start inline-flex items-center gap-2 px-4 py-2.5 rounded-control bg-emerald-verified hover:opacity-90 text-navy font-bold text-xs shadow-sm transition">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
                    <span class="tabular-nums">Hubungi WhatsApp: {{ $waDisplay }}</span>
                </a>
            </div>
        </div>

        <div class="border-t border-navy-elevated">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-5 pb-20 sm:pb-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400 text-center sm:text-left">
                <span>
                    <a href="{{ $adminPortalUrl }}" title="Portal Admin" aria-label="Portal Admin" class="text-inherit no-underline hover:text-slate-300 transition-colors cursor-pointer">&copy;</a>
                    {{ date('Y') }} PT Lintang Rental Transportasi. Seluruh hak cipta dilindungi.
                </span>
                <span>Layanan Pelanggan 24 Jam &bull; Verifikasi Kode Booking</span>
            </div>
        </div>
    </footer>

    <!-- TOMBOL FLOATING WHATSAPP RESMI -->
    <a href="{{ $waGeneralUrl }}"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Chat WhatsApp Admin Lintang-Rental ({{ $waDisplay }})"
       class="print:hidden fixed bottom-4 right-4 sm:bottom-5 sm:right-5 z-50 inline-flex items-center gap-1.5 sm:gap-2 px-3 py-2.5 sm:px-4 sm:py-3 rounded-full bg-emerald-verified hover:bg-emerald-400 text-navy font-bold text-xs sm:text-sm shadow-lg transition hover:-translate-y-0.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-300 focus-visible:ring-offset-2">
        <span class="material-symbols-outlined text-[18px] sm:text-[20px]" aria-hidden="true">chat</span>
        <span class="hidden sm:inline tabular-nums">WhatsApp {{ $waDisplay }}</span>
        <span class="sm:hidden">WA</span>
    </a>

    @stack('scripts')
</body>
</html>
