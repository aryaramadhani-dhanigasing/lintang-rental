<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <!-- Pengaturan dasar meta tag & judul halaman dinamis (default: Lintang-Rental) -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lintang-Rental — Sewa Mobil & Tiket Bus Terpercaya')</title>

    <!-- Memuat aset Tailwind CSS & JavaScript utama lewat Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Memuat library peta interaktif Leaflet.js untuk kebutuhan rute OSRM -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen antialiased">

    <!-- NAVBAR PUBLIK: Menempel di atas layar (sticky) saat halaman di-scroll -->
    <header class="bg-slate-900 text-white sticky top-0 z-50 shadow-md border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            
            <!-- Logo & Nama Brand yang mengarah kembali ke Halaman Utama -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-lg bg-amber-400 text-slate-950 font-black flex items-center justify-center text-sm tracking-tighter shadow">
                    LR
                </div>
                <span class="text-lg font-bold tracking-tight">
                    <span class="text-amber-400">Lintang</span>-Rental
                </span>
            </a>

            <!-- Menu Navigasi Tengah (Tampil di layar tablet/desktop) -->
            <nav class="hidden md:flex items-center gap-7 text-sm font-medium text-slate-300">
                <a href="{{ route('home') }}#cari-bus" class="hover:text-amber-400 transition">Tiket Bus</a>
                <a href="{{ route('home') }}#katalog-mobil" class="hover:text-amber-400 transition">Sewa Mobil</a>
                <a href="{{ route('booking.track') }}" class="hover:text-amber-400 transition">Cek Pesanan / E-Ticket</a>
            </nav>

            <!-- Tombol Aksi Kanan: Lacak Booking + Shortcut Panel Admin jika Admin sedang login -->
            <div class="flex items-center gap-3">
                <a href="{{ route('booking.track') }}"
                   class="px-3.5 py-1.5 text-xs font-semibold rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 transition">
                    Lacak Booking
                </a>
                @auth
                    <a href="{{ route('admin.dashboard') }}"
                       class="hidden sm:inline-block px-3 py-1.5 text-xs font-medium rounded-lg border border-slate-700 text-slate-300 hover:text-white hover:border-slate-500 transition">
                        Panel Admin
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- SLOT KONTEN UTAMA: Diisi otomatis oleh halaman anak (home, booking, checkout, dll) -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- FOOTER: Informasi singkat perusahaan, navigasi cepat, dan catatan pemesanan -->
    <footer class="bg-slate-950 text-slate-400 border-t border-slate-800 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 md:grid-cols-3 gap-8 text-sm">
            <div>
                <h3 class="text-white font-bold text-base mb-2">
                    <span class="text-amber-400">Lintang</span>-Rental
                </h3>
                <p class="text-xs leading-relaxed text-slate-400">
                    Solusi perjalanan nyaman untuk sewa mobil harian/wisata dan pemesanan tiket bus antar kota dengan pemilihan kursi langsung dan estimasi rute akurat.
                </p>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-2">Layanan Kami</h4>
                <ul class="space-y-1.5 text-xs">
                    <li><a href="{{ route('home') }}#cari-bus" class="hover:text-amber-400">Pemesanan Tiket Bus Antar Kota</a></li>
                    <li><a href="{{ route('home') }}#katalog-mobil" class="hover:text-amber-400">Sewa Mobil Harian & Keluarga</a></li>
                    <li><a href="{{ route('booking.track') }}" class="hover:text-amber-400">Cek Status Pembayaran & E-Ticket</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-2">Bantuan Pelanggan</h4>
                <p class="text-xs text-slate-400">Pemesanan cepat tanpa perlu membuat akun. Simpan Kode Booking Anda untuk mengecek status verifikasi pembayaran.</p>
            </div>
        </div>
        <div class="border-t border-slate-900 py-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} Lintang-Rental. All rights reserved.
        </div>
    </footer>

    <!-- SLOT SCRIPT TAMBAHAN: Menampung kode JavaScript khusus dari halaman tertentu (misal peta OSRM) -->
    @stack('scripts')
</body>
</html>