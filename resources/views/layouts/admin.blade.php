@php
    $logoAsset = asset(config('services.business.logo_path', 'images/lintangrental-logo.png'));
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') - Lintang-Rental</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-canvas font-sans antialiased text-slate-800" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">

        <!-- Overlay Gelap saat Sidebar dibuka di layar HP/Tablet -->
        <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
            class="fixed inset-0 z-20 bg-navy/70 lg:hidden" style="display: none;">
        </div>

        <!-- Sidebar Navigasi (#0B192C Deep Midnight Navy) -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-30 w-64 bg-navy text-white flex flex-col justify-between transition-transform duration-200 ease-in-out lg:static lg:translate-x-0 shrink-0 border-r border-navy-elevated">
            <div class="overflow-y-auto">
                <!-- Brand Logo dalam Wadah Putih (tanpa teks duplikat) + Tombol Tutup (X) di HP -->
                <div class="h-16 flex items-center justify-between px-4 border-b border-navy-elevated">
                    <a href="{{ route('admin.dashboard') }}"
                       aria-label="Dashboard Admin Lintang-Rental"
                       class="bg-white px-3 py-1.5 rounded-xl shadow-sm inline-flex items-center">
                        <img src="{{ $logoAsset }}" alt="Logo Lintang-Rental" class="h-8 w-auto object-contain">
                    </a>
                    <button @click="sidebarOpen = false"
                        aria-label="Tutup menu sidebar"
                        class="lg:hidden text-on-navy-muted hover:text-white focus:outline-none p-1">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Menu Navigasi -->
                <nav class="mt-5 px-3 space-y-1 text-sm pb-6">
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-electric-cyan text-white font-semibold shadow-sm' : 'text-on-navy-muted hover:bg-navy-elevated hover:text-white' }}">
                        <span>Dashboard Ringkasan</span>
                    </a>

                    <p class="px-3 pt-4 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Master Data</p>

                    <a href="{{ route('admin.categories.index') }}"
                        class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('admin.categories.*') ? 'bg-electric-cyan text-white font-semibold shadow-sm' : 'text-on-navy-muted hover:bg-navy-elevated hover:text-white' }}">
                        <span>Kategori Layanan</span>
                    </a>

                    <a href="{{ route('admin.vehicles.index') }}"
                        class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('admin.vehicles.*') ? 'bg-electric-cyan text-white font-semibold shadow-sm' : 'text-on-navy-muted hover:bg-navy-elevated hover:text-white' }}">
                        <span>Armada Mobil &amp; Bus</span>
                    </a>

                    <a href="{{ route('admin.routes.index') }}"
                        class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('admin.routes.*') ? 'bg-electric-cyan text-white font-semibold shadow-sm' : 'text-on-navy-muted hover:bg-navy-elevated hover:text-white' }}">
                        <span>Rute &amp; Peta Perjalanan</span>
                    </a>

                    <a href="{{ route('admin.bus-schedules.index') }}"
                        class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('admin.bus-schedules.*') ? 'bg-electric-cyan text-white font-semibold shadow-sm' : 'text-on-navy-muted hover:bg-navy-elevated hover:text-white' }}">
                        <span>Jadwal Keberangkatan Bus</span>
                    </a>

                    <p class="px-3 pt-4 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Operasional</p>

                    <a href="{{ route('admin.bookings.index') }}"
                        class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('admin.bookings.*') ? 'bg-electric-cyan text-white font-semibold shadow-sm' : 'text-on-navy-muted hover:bg-navy-elevated hover:text-white' }}">
                        <span>Pesanan &amp; Pembayaran</span>
                    </a>

                    <a href="{{ route('admin.whatsapp-templates.index') }}"
                        class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('admin.whatsapp-templates.*') ? 'bg-electric-cyan text-white font-semibold shadow-sm' : 'text-on-navy-muted hover:bg-navy-elevated hover:text-white' }}">
                        <span>Template WhatsApp</span>
                    </a>

                    <p class="px-3 pt-4 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Pengaturan &amp; Akses</p>

                    <a href="{{ route('admin.admins.index') }}"
                        class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('admin.admins.*') ? 'bg-electric-cyan text-white font-semibold shadow-sm' : 'text-on-navy-muted hover:bg-navy-elevated hover:text-white' }}">
                        <span>Kelola Akun Admin</span>
                    </a>
                </nav>
            </div>

            <!-- Info User Login & Logout -->
            <div class="p-4 border-t border-navy-elevated text-xs bg-navy">
                <p class="text-slate-400">Login sebagai:</p>
                <p class="font-semibold text-white truncate mt-0.5">{{ Auth::user()->name }}</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit"
                        class="w-full py-2 px-3 bg-navy-elevated hover:bg-rose-600 text-slate-200 hover:text-white rounded-lg text-xs font-medium transition">
                        Keluar (Logout)
                    </button>
                </form>
            </div>
        </aside>

        <!-- Area Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Header Bar -->
            <header
                class="h-16 bg-white border-b border-border-crisp px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <!-- Tombol Burger Menu (Hanya muncul di HP & Tablet) -->
                    <button @click="sidebarOpen = true"
                        aria-label="Buka menu sidebar"
                        class="lg:hidden p-2 -ml-2 rounded-lg text-slate-600 hover:bg-slate-100 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-on-surface truncate">@yield('header', 'Dashboard')</h1>
                </div>

                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
                    class="shrink-0 inline-flex items-center px-3 py-1.5 text-xs font-semibold text-electric-cyan-hover bg-electric-cyan-soft border border-electric-cyan/30 hover:bg-electric-cyan hover:text-white rounded-lg transition">
                    Lihat Website Publik ↗
                </a>
            </header>

            <!-- Konten Dinamis -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>
        </div>

    </div>
</body>

</html>
