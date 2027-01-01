@php
    $logoAsset = asset(config('services.business.logo_path', 'images/lintangrental-logo.png'));
@endphp
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Portal Admin — Lintang-Rental</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-body text-on-canvas antialiased bg-navy min-h-screen overflow-x-clip">
        <div class="relative min-h-screen flex flex-col justify-center items-center px-4 py-10 overflow-hidden">
            <!-- Aksen grid & glow halus Palette 02 -->
            <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 1280 720" fill="none" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <defs>
                    <radialGradient id="loginGlow" cx="50%" cy="20%" r="55%">
                        <stop offset="0%" stop-color="#0284C7" stop-opacity="0.22"></stop>
                        <stop offset="100%" stop-color="#0B192C" stop-opacity="0"></stop>
                    </radialGradient>
                    <pattern id="loginGrid" width="56" height="56" patternUnits="userSpaceOnUse">
                        <path d="M 56 0 L 0 0 0 56" stroke="#132A4A" stroke-width="1"></path>
                    </pattern>
                </defs>
                <rect width="1280" height="720" fill="url(#loginGrid)"></rect>
                <rect width="1280" height="720" fill="url(#loginGlow)"></rect>
            </svg>

            <div class="relative z-10 w-full max-w-md space-y-6">
                <!-- Logo Resmi dalam Wadah Putih (tanpa teks duplikat) -->
                <div class="flex flex-col items-center gap-3 text-center">
                    <a href="{{ route('home') }}"
                       aria-label="Kembali ke Beranda Lintang-Rental"
                       class="bg-white px-4 py-2 rounded-2xl shadow-md inline-flex items-center">
                        <img src="{{ $logoAsset }}" alt="Logo Lintang-Rental" class="h-11 w-auto object-contain">
                    </a>
                    <p class="text-xs font-medium text-on-navy-muted tracking-wide uppercase">
                        Portal Administrasi Internal
                    </p>
                </div>

                <!-- Kartu Login -->
                <div class="bg-surface rounded-card border border-border-crisp shadow-2xl p-6 sm:p-8">
                    {{ $slot }}
                </div>

                <p class="text-center text-xs text-slate-400">
                    <a href="{{ route('home') }}" class="hover:text-white transition">&larr; Kembali ke Website Utama</a>
                </p>
            </div>
        </div>
    </body>
</html>
