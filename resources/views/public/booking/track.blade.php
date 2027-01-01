@extends('layouts.public')

@section('title', 'Lacak Pesanan & E-Ticket — Lintang-Rental')

@section('content')
    @php
        $waNumber = $business['whatsapp_number'] ?? '6283825265732';
        $waDisplay = $business['whatsapp_display'] ?? '0838-2526-5732';
        $logoAsset = asset($business['logo_path'] ?? 'images/lintangrental-logo.png');
        $poolMapsUrl = $business['pool_maps_url'] ?? 'https://maps.app.goo.gl/NwZTaP69AHjS6C6V7';
    @endphp

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 pb-16 space-y-8">
        <!-- Kartu Form Pencarian -->
        <section class="print:hidden bg-surface rounded-card border border-border-crisp shadow-card p-5 sm:p-7 space-y-4">
            <div>
                <h1 class="font-headline font-extrabold text-xl sm:text-2xl text-on-surface">Lacak Pesanan &amp; E-Ticket</h1>
                <p class="text-xs sm:text-sm text-on-surface-muted mt-1">
                    Masukkan kombinasi <strong>Kode Booking</strong> dan <strong>Nomor WhatsApp atau NIK Pemesan</strong> untuk menjaga privasi data perjalanan Anda.
                </p>
            </div>

            <form action="{{ route('booking.track') }}" method="GET"
                  class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <label class="md:col-span-5 flex flex-col gap-1.5 min-w-0">
                    <span class="text-xs font-semibold text-on-surface">Kode Booking <span class="text-rose-500">*</span></span>
                    <input type="text"
                           name="booking_code"
                           value="{{ $bookingCode }}"
                           placeholder="Contoh: LR-20261231-ABCD"
                           required
                           class="w-full rounded-control border-border-crisp bg-surface px-4 py-3 text-sm text-on-surface uppercase tabular-nums placeholder:normal-case placeholder:text-on-surface-subtle focus:border-electric-cyan focus:ring-2 focus:ring-electric-cyan-soft">
                </label>

                <label class="md:col-span-4 flex flex-col gap-1.5 min-w-0">
                    <span class="text-xs font-semibold text-on-surface">Nomor WhatsApp / NIK Pemesan <span class="text-rose-500">*</span></span>
                    <input type="text"
                           name="verification"
                           value="{{ $verifier }}"
                           placeholder="0812xxxxxxxx atau 16 digit NIK"
                           required
                           class="w-full rounded-control border-border-crisp bg-surface px-4 py-3 text-sm text-on-surface tabular-nums placeholder:text-on-surface-subtle focus:border-electric-cyan focus:ring-2 focus:ring-electric-cyan-soft">
                </label>

                <div class="md:col-span-3">
                    <button type="submit"
                            class="w-full h-[46px] inline-flex items-center justify-center gap-2 px-5 rounded-control bg-electric-cyan hover:bg-electric-cyan-hover text-white font-semibold text-sm shadow-sm transition whitespace-nowrap">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">search</span>
                        <span>Cek Pesanan</span>
                    </button>
                </div>
            </form>
        </section>

        @if ($validationError)
            <div class="rounded-card bg-vibrant-orange-soft border border-vibrant-orange/30 p-4 text-sm text-on-vibrant-orange-soft flex items-start gap-2.5">
                <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5" aria-hidden="true">info</span>
                <span>{{ $validationError }}</span>
            </div>
        @endif

        @if ($notFound)
            <div class="bg-surface rounded-card border border-border-crisp shadow-card p-8 sm:p-10 text-center space-y-2.5">
                <span class="material-symbols-outlined text-[40px] text-on-surface-subtle" aria-hidden="true">search_off</span>
                <h2 class="font-headline font-bold text-lg text-on-surface">Pesanan Tidak Ditemukan</h2>
                <p class="text-xs sm:text-sm text-on-surface-muted max-w-md mx-auto">
                    Pastikan <strong>Kode Booking</strong> dan <strong>Nomor WhatsApp / NIK KTP</strong> sesuai dengan data yang digunakan saat pemesanan.
                </p>
            </div>
        @endif

        @if ($booking)
            @php
                $paymentStatus = $booking->payment->payment_status ?? 'pending';
                $bookingStatus = $booking->status;

                $isVerifiedPaid = in_array($bookingStatus, ['paid', 'verified', 'confirmed', 'completed'], true)
                    || in_array($paymentStatus, ['paid', 'verified'], true);
                $isCompleted = $bookingStatus === 'completed';
                $isWaiting = in_array($bookingStatus, ['waiting_verification'], true)
                    || in_array($paymentStatus, ['waiting_verification', 'pending_verification'], true);
                $isCancelled = in_array($bookingStatus, ['cancelled', 'rejected'], true);

                $badge = match (true) {
                    $isCompleted => [
                        'label' => 'Selesai Total',
                        'icon' => 'task_alt',
                        'bg' => 'bg-emerald-verified-soft',
                        'text' => 'text-on-emerald-verified-soft',
                        'short' => 'SELESAI',
                    ],
                    $isVerifiedPaid => [
                        'label' => 'Pembayaran Terverifikasi',
                        'icon' => 'verified',
                        'bg' => 'bg-emerald-verified-soft',
                        'text' => 'text-on-emerald-verified-soft',
                        'short' => 'LUNAS',
                    ],
                    $isWaiting => [
                        'label' => 'Menunggu Verifikasi Admin',
                        'icon' => 'schedule',
                        'bg' => 'bg-vibrant-orange-soft',
                        'text' => 'text-on-vibrant-orange-soft',
                        'short' => 'VERIFIKASI',
                    ],
                    $isCancelled => [
                        'label' => $bookingStatus === 'rejected' ? 'Pesanan Ditolak' : 'Pesanan Dibatalkan',
                        'icon' => 'cancel',
                        'bg' => 'bg-rose-100',
                        'text' => 'text-rose-800',
                        'short' => strtoupper($bookingStatus === 'rejected' ? 'DITOLAK' : 'BATAL'),
                    ],
                    default => [
                        'label' => 'Menunggu Pembayaran',
                        'icon' => 'pending_actions',
                        'bg' => 'bg-vibrant-orange-soft',
                        'text' => 'text-on-vibrant-orange-soft',
                        'short' => 'BELUM LUNAS',
                    ],
                };

                $nik = (string) ($booking->customer_id_number ?? '');
                $maskedNik = strlen($nik) >= 8
                    ? substr($nik, 0, 4) . str_repeat('•', max(4, strlen($nik) - 8)) . substr($nik, -4)
                    : ($nik ?: '-');

                $waTrackMessage = "Halo Admin Lintang-Rental, saya ingin menanyakan pesanan dengan Kode Booking {$booking->booking_code} atas nama {$booking->customer_name}.";
                $waTrackUrl = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($waTrackMessage);
            @endphp

            <!-- Kartu E-Ticket / Invoice Model Boarding Pass -->
            <article class="bg-surface rounded-card shadow-lg border border-border-crisp overflow-hidden">
                <!-- Header Tiket (#0B192C Deep Midnight Navy) -->
                <header class="bg-navy text-on-navy px-5 sm:px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-3">
                        <div class="bg-white px-3 py-1.5 rounded-xl shadow-sm inline-flex items-center shrink-0">
                            <img src="{{ $logoAsset }}" alt="Logo Lintang-Rental" class="h-8 w-auto object-contain">
                        </div>
                        <span class="px-2.5 py-1 rounded-md bg-navy-elevated border border-electric-cyan/30 font-headline font-bold text-[11px] text-electric-cyan-soft tracking-wider">
                            {{ $isVerifiedPaid ? 'E-TICKET RESMI' : 'RINGKASAN PESANAN' }}
                        </span>
                    </div>

                    <span class="inline-flex items-center gap-1.5 self-start sm:self-center px-3.5 py-1.5 rounded-full {{ $badge['bg'] }} {{ $badge['text'] }} text-xs font-semibold shrink-0">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">{{ $badge['icon'] }}</span>
                        <span>{{ $badge['label'] }}</span>
                    </span>
                </header>

                <!-- Body Tiket (8 cols detail + 4 cols QR stub) -->
                <div class="grid grid-cols-1 lg:grid-cols-12">
                    <div class="lg:col-span-8 p-5 sm:p-7 flex flex-col justify-between gap-6 min-w-0">
                        <!-- Judul Layanan / Rute -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-border-crisp">
                            @if($booking->booking_type === 'bus_ticket' && $booking->busSchedule)
                                <h2 class="font-headline font-extrabold text-xl sm:text-2xl text-on-surface uppercase tracking-tight">
                                    {{ $booking->busSchedule->route->origin ?? '-' }}
                                    <span class="text-electric-cyan mx-1">&rarr;</span>
                                    {{ $booking->busSchedule->route->destination ?? '-' }}
                                </h2>
                                <span class="self-start sm:self-center px-3 py-1 rounded-lg bg-canvas border border-border-crisp text-xs font-semibold text-on-surface shrink-0">
                                    {{ $booking->busSchedule->vehicle->name ?? 'Armada Bus' }}
                                </span>
                            @else
                                <h2 class="font-headline font-extrabold text-xl sm:text-2xl text-on-surface tracking-tight">
                                    {{ $booking->vehicle->name ?? 'Sewa Mobil Harian' }}
                                </h2>
                                <span class="self-start sm:self-center px-3 py-1 rounded-lg bg-canvas border border-border-crisp text-xs font-semibold text-on-surface shrink-0 tabular-nums">
                                    {{ $booking->vehicle->plate_number ?? '-' }}
                                </span>
                            @endif
                        </div>

                        <!-- Grid Detail Penumpang / Penyewa -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 text-sm">
                            <div>
                                <span class="block text-xs font-medium text-on-surface-muted">
                                    {{ $booking->booking_type === 'bus_ticket' ? 'Nama Pemesan / Penumpang' : 'Nama Penyewa' }}
                                </span>
                                <span class="block font-headline font-bold text-on-surface mt-0.5">{{ $booking->customer_name }}</span>
                            </div>

                            <div>
                                <span class="block text-xs font-medium text-on-surface-muted">NIK KTP</span>
                                <span class="block font-headline font-bold text-on-surface tabular-nums mt-0.5">{{ $maskedNik }}</span>
                            </div>

                            <div>
                                <span class="block text-xs font-medium text-on-surface-muted">Tanggal &amp; Waktu</span>
                                <span class="block font-headline font-bold text-on-surface tabular-nums mt-0.5">
                                    @if($booking->booking_type === 'bus_ticket' && $booking->busSchedule)
                                        {{ $booking->start_date->translatedFormat('d M Y') }} &bull; {{ \Carbon\Carbon::parse($booking->busSchedule->departure_time)->format('H:i') }} WIB
                                    @else
                                        {{ $booking->start_date->translatedFormat('d M Y') }}
                                        @if($booking->end_date)
                                            &ndash; {{ $booking->end_date->translatedFormat('d M Y') }}
                                        @endif
                                    @endif
                                </span>
                            </div>

                            <div>
                                @if($booking->booking_type === 'bus_ticket')
                                    <span class="block text-xs font-medium text-on-surface-muted">Nomor Kursi</span>
                                    <span class="block font-headline font-bold text-electric-cyan-hover tabular-nums mt-0.5">
                                        {{ $booking->bookingSeats->pluck('busSeat.seat_number')->filter()->implode(', ') ?: '-' }}
                                    </span>
                                @else
                                    <span class="block text-xs font-medium text-on-surface-muted">Durasi Sewa</span>
                                    <span class="block font-headline font-bold text-electric-cyan-hover tabular-nums mt-0.5">
                                        {{ $booking->total_days }} Hari
                                    </span>
                                @endif
                            </div>

                            <div>
                                <span class="block text-xs font-medium text-on-surface-muted">Tanggal Dipesan</span>
                                <span class="block font-headline font-bold text-on-surface tabular-nums mt-0.5">
                                    {{ $booking->created_at->translatedFormat('d M Y, H:i') }} WIB
                                </span>
                            </div>

                            @if($booking->status === 'completed')
                                <div>
                                    <span class="block text-xs font-medium text-on-surface-muted">Tanggal Diselesaikan</span>
                                    <span class="block font-headline font-bold text-emerald-700 tabular-nums mt-0.5">
                                        {{ ($booking->completed_at ?? $booking->updated_at)->translatedFormat('d M Y, H:i') }} WIB
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Titik Naik / Metode Serah Terima -->
                        <div class="pt-4 border-t border-border-crisp flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs sm:text-sm">
                            <div class="flex items-start gap-2 min-w-0">
                                <span class="material-symbols-outlined text-[19px] text-electric-cyan-hover shrink-0 mt-0.5" aria-hidden="true">location_on</span>
                                <span class="text-on-surface">
                                    @if($booking->booking_type === 'car_rental')
                                        <strong>{{ $booking->handover_method === 'surabaya_delivery' ? 'Antar-Jemput Area Surabaya:' : 'Ambil di Garasi Pusat:' }}</strong>
                                    @else
                                        <strong>Titik Naik:</strong>
                                    @endif
                                    {{ $booking->pickup_address ?: ($booking->busSchedule->route->origin ?? 'Pool Pusat Waru') }}
                                </span>
                            </div>

                            @if($booking->handover_method === 'garage_pickup' || $booking->booking_type === 'bus_ticket')
                                <a href="{{ $poolMapsUrl }}" target="_blank" rel="noopener noreferrer"
                                   class="print:hidden inline-flex items-center gap-1 text-xs font-semibold text-electric-cyan-hover hover:underline shrink-0">
                                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">map</span>
                                    <span>Google Maps ↗</span>
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Stub QR & Kode Booking (4 cols kanan) -->
                    <div class="lg:col-span-4 relative border-t lg:border-t-0 lg:border-l border-dashed border-border-seat bg-canvas/70 p-6 flex flex-col items-center justify-center text-center gap-4">
                        <span class="hidden lg:block absolute -top-3 -left-3 w-6 h-6 rounded-full bg-canvas border border-border-crisp" aria-hidden="true"></span>
                        <span class="hidden lg:block absolute -bottom-3 -left-3 w-6 h-6 rounded-full bg-canvas border border-border-crisp" aria-hidden="true"></span>

                        <!-- Kotak Kode Verifikasi Visual -->
                        <div class="p-3 bg-surface rounded-control border border-border-crisp shadow-sm">
                            <svg width="116" height="116" viewBox="0 0 21 21" fill="none" aria-label="Kode visual E-Ticket {{ $booking->booking_code }}">
                                <rect width="21" height="21" fill="#FFFFFF"></rect>
                                <rect x="1" y="1" width="7" height="7" fill="#0F172A"></rect>
                                <rect x="2" y="2" width="5" height="5" fill="#FFFFFF"></rect>
                                <rect x="3" y="3" width="3" height="3" fill="#0F172A"></rect>
                                <rect x="13" y="1" width="7" height="7" fill="#0F172A"></rect>
                                <rect x="14" y="2" width="5" height="5" fill="#FFFFFF"></rect>
                                <rect x="15" y="3" width="3" height="3" fill="#0F172A"></rect>
                                <rect x="1" y="13" width="7" height="7" fill="#0F172A"></rect>
                                <rect x="2" y="14" width="5" height="5" fill="#FFFFFF"></rect>
                                <rect x="3" y="15" width="3" height="3" fill="#0F172A"></rect>
                                <rect x="9" y="1" width="1" height="1" fill="#0F172A"></rect>
                                <rect x="11" y="1" width="1" height="2" fill="#0F172A"></rect>
                                <rect x="9" y="3" width="2" height="1" fill="#0F172A"></rect>
                                <rect x="10" y="5" width="2" height="2" fill="#0F172A"></rect>
                                <rect x="1" y="9" width="2" height="1" fill="#0F172A"></rect>
                                <rect x="4" y="9" width="3" height="1" fill="#0F172A"></rect>
                                <rect x="8" y="9" width="2" height="2" fill="#0F172A"></rect>
                                <rect x="11" y="9" width="2" height="1" fill="#0F172A"></rect>
                                <rect x="14" y="9" width="3" height="1" fill="#0F172A"></rect>
                                <rect x="18" y="9" width="2" height="2" fill="#0F172A"></rect>
                                <rect x="2" y="11" width="2" height="1" fill="#0F172A"></rect>
                                <rect x="6" y="11" width="2" height="1" fill="#0F172A"></rect>
                                <rect x="10" y="11" width="3" height="2" fill="#0F172A"></rect>
                                <rect x="15" y="11" width="2" height="2" fill="#0F172A"></rect>
                                <rect x="9" y="14" width="2" height="2" fill="#0F172A"></rect>
                                <rect x="13" y="14" width="3" height="2" fill="#0F172A"></rect>
                                <rect x="17" y="14" width="3" height="1" fill="#0F172A"></rect>
                                <rect x="10" y="17" width="3" height="3" fill="#0F172A"></rect>
                                <rect x="14" y="17" width="2" height="2" fill="#0F172A"></rect>
                                <rect x="17" y="17" width="3" height="3" fill="#0F172A"></rect>
                            </svg>
                        </div>

                        <div class="space-y-1">
                            <span class="block text-xs text-on-surface-muted font-medium">Kode Booking</span>
                            <span class="block font-headline font-extrabold text-base text-on-surface tabular-nums">{{ $booking->booking_code }}</span>
                            <span class="mt-1 inline-flex items-center justify-center px-3 py-1 rounded-full {{ $badge['bg'] }} {{ $badge['text'] }} text-xs font-semibold tabular-nums">
                                {{ $badge['short'] }} &bull; Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Bar Aksi Bawah -->
                <div class="print:hidden px-5 sm:px-6 py-4 bg-canvas border-t border-border-crisp flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <button type="button"
                                onclick="window.print()"
                                class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-control bg-electric-cyan hover:bg-electric-cyan-hover text-white font-semibold text-sm shadow-sm transition">
                            <span class="material-symbols-outlined text-[19px]" aria-hidden="true">print</span>
                            <span>Cetak / Download E-Ticket (PDF)</span>
                        </button>

                        @if(! $isVerifiedPaid && ! $isCancelled)
                            <a href="{{ route('booking.checkout', $booking->booking_code) }}"
                               class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-control bg-navy hover:bg-navy-elevated text-white font-semibold text-sm transition">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">payments</span>
                                <span>Lanjut Pembayaran</span>
                            </a>
                        @endif
                    </div>

                    <a href="{{ $waTrackUrl }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-control bg-emerald-verified hover:opacity-90 text-navy font-bold text-sm shadow-sm transition">
                        <span class="material-symbols-outlined text-[19px]" aria-hidden="true">chat</span>
                        <span class="tabular-nums">Hubungi Admin via WhatsApp ({{ $waDisplay }})</span>
                    </a>
                </div>
            </article>
        @endif
    </div>
@endsection
