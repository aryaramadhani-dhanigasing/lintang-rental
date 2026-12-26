<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') - Lintang-Rental</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 font-sans antialiased text-slate-800" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">

        <!-- Overlay Gelap saat Sidebar dibuka di layar HP/Tablet -->
        <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
            class="fixed inset-0 z-20 bg-slate-900/60 lg:hidden" style="display: none;">
        </div>

        <!-- Sidebar Navigasi (Slide-out di HP/Tablet, Tetap di PC/Laptop) -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-30 w-64 bg-slate-900 text-white flex flex-col justify-between transition-transform duration-200 ease-in-out lg:static lg:translate-x-0 shrink-0">
            <div>
                <!-- Brand Logo + Tombol Tutup (X) di HP -->
                <div class="h-16 flex items-center justify-between px-6 border-b border-slate-800">
                    <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold tracking-tight">
                        <span class="text-amber-400">Lintang</span>-Rental
                    </a>
                    <button @click="sidebarOpen = false"
                        class="lg:hidden text-slate-400 hover:text-white focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Menu Navigasi -->
                <nav class="mt-6 px-3 space-y-1 text-sm">
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-amber-500 text-slate-900 font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>Dashboard Ringkasan</span>
                    </a>

                    <p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-slate-500">Master Data
                    </p>

                    <a href="{{ route('admin.categories.index') }}"
                        class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('admin.categories.*') ? 'bg-amber-500 text-slate-900 font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>Kategori Layanan</span>
                    </a>



                    <a href="{{ route('admin.vehicles.index') }}"
                        class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('admin.vehicles.*') ? 'bg-amber-500 text-slate-900 font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>Armada Mobil & Bus</span>
                    </a>


                    <a href="{{ route('admin.routes.index') }}"
                        class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('admin.routes.*') ? 'bg-amber-500 text-slate-900 font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>Rute & Peta Perjalanan</span>
                    </a>

                    <a href="{{ route('admin.bus-schedules.index') }}"
                        class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('admin.bus-schedules.*') ? 'bg-amber-500 text-slate-900 font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>Jadwal Keberangkatan Bus</span>
                    </a>

                    <p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-slate-500">Operasional
                    </p>

                    <a href="{{ route('admin.bookings.index') }}"
                        class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('admin.bookings.*') ? 'bg-amber-500 text-slate-900 font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>Pesanan & Pembayaran</span>
                    </a>

                    <a href="{{ route('admin.whatsapp-templates.index') }}"
                        class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('admin.whatsapp-templates.*') ? 'bg-amber-500 text-slate-900 font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>Template WhatsApp</span>
                    </a>

                    <a href="#"
                        class="flex items-center px-3 py-2.5 rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white">
                        <span>Kelola Akun Admin</span>
                    </a>
                </nav>
            </div>

            <!-- Info User Login & Logout -->
            <div class="p-4 border-t border-slate-800 text-xs">
                <p class="text-slate-400">Login sebagai:</p>
                <p class="font-semibold text-white truncate mt-0.5">{{ Auth::user()->name }}</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit"
                        class="w-full py-2 px-3 bg-slate-800 hover:bg-rose-600 text-slate-200 hover:text-white rounded-lg text-xs font-medium transition">
                        Keluar (Logout)
                    </button>
                </form>
            </div>
        </aside>

        <!-- Area Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Header Bar -->
            <header
                class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <!-- Tombol Burger Menu (Hanya muncul di HP & Tablet) -->
                    <button @click="sidebarOpen = true"
                        class="lg:hidden p-2 -ml-2 rounded-lg text-slate-600 hover:bg-slate-100 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-slate-800 truncate">@yield('header', 'Dashboard')
                    </h1>
                </div>

                <a href="/" target="_blank"
                    class="shrink-0 inline-flex items-center px-3 py-1.5 text-xs font-medium text-amber-700 bg-amber-50 border border-amber-200 hover:bg-amber-100 rounded-lg transition">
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