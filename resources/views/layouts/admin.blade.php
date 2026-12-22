<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') - Lintang-Rental</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 font-sans antialiased text-slate-800" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex">
        <!-- Sidebar Desktop & Mobile -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-30 w-64 bg-slate-900 text-white transition-transform duration-200 ease-in-out lg:static lg:translate-x-0 flex flex-col justify-between">
            <div>
                <!-- Brand Logo -->
                <div class="h-16 flex items-center px-6 border-b border-slate-800">
                    <span class="text-xl font-bold tracking-wide text-amber-400">Lintang</span>
                    <span class="text-xl font-bold tracking-wide text-white">-Rental</span>
                </div>

                <!-- Menu Navigasi -->
                <nav class="mt-6 px-3 space-y-1 text-sm">
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-amber-500 text-slate-900 font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>Dashboard Ringkasan</span>
                    </a>

                    <p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-slate-500">Master Data</p>
                    <a href="#" class="flex items-center px-3 py-2.5 rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white">
                        <span>Kategori Layanan</span>
                    </a>
                    <a href="#" class="flex items-center px-3 py-2.5 rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white">
                        <span>Armada Mobil & Bus</span>
                    </a>
                    <a href="#" class="flex items-center px-3 py-2.5 rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white">
                        <span>Rute & Peta Perjalanan</span>
                    </a>
                    <a href="#" class="flex items-center px-3 py-2.5 rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white">
                        <span>Jadwal Keberangkatan Bus</span>
                    </a>

                    <p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-slate-500">Operasional</p>
                    <a href="#" class="flex items-center px-3 py-2.5 rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white">
                        <span>Pesanan & Pembayaran</span>
                    </a>
                    <a href="#" class="flex items-center px-3 py-2.5 rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white">
                        <span>Template WhatsApp</span>
                    </a>
                    <a href="#" class="flex items-center px-3 py-2.5 rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white">
                        <span>Kelola Akun Admin</span>
                    </a>
                </nav>
            </div>

            <!-- Profil & Logout -->
            <div class="p-4 border-t border-slate-800">
                <div class="text-xs text-slate-400 mb-2">Login sebagai:</div>
                <div class="text-sm font-semibold text-white truncate">{{ Auth::user()->name }}</div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 text-xs font-medium text-rose-400 hover:bg-slate-800 rounded-lg transition">
                        Keluar (Logout)
                    </button>
                </form>
            </div>
        </aside>

        <!-- Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Header Topbar -->
            <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 lg:px-8">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-md text-slate-600 hover:bg-slate-100">
                        ☰
                    </button>
                    <h1 class="text-lg font-bold text-slate-800">@yield('header', 'Dashboard Admin')</h1>
                </div>
                <a href="/" target="_blank" class="text-xs font-medium text-amber-600 hover:text-amber-700 border border-amber-300 px-3 py-1.5 rounded-lg">
                    Lihat Website Publik ↗
                </a>
            </header>

            <!-- Isi Halaman -->
            <main class="flex-1 p-4 lg:p-8">
                @if (session('success'))
                    <div class="mb-6 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>