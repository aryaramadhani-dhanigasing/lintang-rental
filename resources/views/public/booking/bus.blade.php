@extends('layouts.public')

@section('title', 'Pilih Kursi & Rute Bus — ' . ($busSchedule->route->origin ?? '') . ' → ' . ($busSchedule->route->destination ?? '') . ' | Lintang-Rental')
@section('load_recaptcha', '1')

@section('content')
    @php
        $route = $busSchedule->route;
        $vehicle = $busSchedule->vehicle;
        $groupedRows = $seats->groupBy('row');
        $occupiedLookup = array_flip(array_map('intval', $occupiedSeatIds ?? []));
        $oldSeatIds = array_map('intval', (array) old('seat_ids', []));
        $pricePerSeat = (float) $busSchedule->price_per_seat;
        $waNumber = $business['whatsapp_number'] ?? '6283825265732';
        $waDisplay = $business['whatsapp_display'] ?? '0838-2526-5732';
        $hasGps = $route && $route->origin_lat && $route->origin_lng && $route->destination_lat && $route->destination_lng;
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 pb-16 space-y-6">
        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-xs sm:text-sm text-on-surface-muted">
            <a href="{{ route('home') }}" class="hover:text-electric-cyan-hover font-medium transition">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('home') }}#hasil-bus" class="hover:text-electric-cyan-hover font-medium transition">Jadwal Bus</a>
            <span aria-hidden="true">/</span>
            <span class="font-semibold text-on-surface">Pilih Kursi</span>
        </nav>

        <!-- Compact Route Summary Header (#0B192C Deep Midnight Navy) -->
        <section class="bg-navy text-on-navy rounded-card p-5 sm:p-6 space-y-3 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-navy-elevated border border-electric-cyan/40 text-electric-cyan-soft text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-electric-cyan" aria-hidden="true"></span>
                    <span>Layanan Bus Antar-Kota &mdash; Khusus Koridor Pulau Jawa</span>
                </span>
                <span class="text-xs text-on-navy-muted font-medium">
                    Pemesanan Langsung &bull; Verifikasi Kode Booking
                </span>
            </div>

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-x-3 gap-y-2 min-w-0">
                    <h1 class="font-headline font-extrabold text-xl sm:text-2xl text-white">
                        {{ $route->origin ?? '-' }}
                        <span class="text-electric-cyan mx-1">&rarr;</span>
                        {{ $route->destination ?? '-' }}
                    </h1>
                    <span class="px-2.5 py-1 rounded-lg bg-navy-elevated text-white text-xs font-semibold">
                        {{ $vehicle->name ?? 'Armada Bus' }}
                    </span>
                    <span class="text-xs sm:text-sm text-on-navy-muted tabular-nums">
                        {{ $busSchedule->departure_date->translatedFormat('d M Y') }} &bull; {{ \Carbon\Carbon::parse($busSchedule->departure_time)->format('H:i') }} WIB
                    </span>
                </div>

                <div class="font-headline font-extrabold text-lg sm:text-xl text-electric-cyan-soft tabular-nums shrink-0">
                    Rp {{ number_format($pricePerSeat, 0, ',', '.') }}
                    <span class="text-xs font-normal text-on-navy-muted">/ kursi</span>
                </div>
            </div>
        </section>

        @if (! $isJavaRoute)
            <div class="rounded-card bg-vibrant-orange-soft border border-vibrant-orange/40 p-4 text-sm text-on-vibrant-orange-soft flex items-start gap-2.5">
                <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5" aria-hidden="true">warning</span>
                <p>Rute ini terdeteksi di luar koridor operasional Pulau Jawa. Pemesanan bus PO Lintang-Rental hanya melayani rute antar-kota di wilayah Pulau Jawa.</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-card bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800">
                <div class="flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-[20px] text-rose-600 shrink-0 mt-0.5" aria-hidden="true">error</span>
                    <div class="space-y-1">
                        <p class="font-semibold">Mohon periksa kembali pesanan kursi Anda:</p>
                        <ul class="list-disc list-inside text-xs space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <!-- Layout 12 Kolom (7 Denah & Peta / 5 Form Penumpang) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- KOLOM KIRI (7 cols): Denah Kursi 2-2 & Peta Leaflet + OSRM -->
            <div class="lg:col-span-7 space-y-6 min-w-0">

                <!-- Kartu Denah Kursi Bus 2-2 -->
                <section class="bg-surface rounded-card border border-border-crisp shadow-card p-5 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 mb-5 border-b border-border-crisp">
                        <div>
                            <h2 class="font-headline font-bold text-lg text-on-surface">Pilih Nomor Kursi Bus</h2>
                            <p class="text-xs sm:text-sm text-on-surface-muted mt-0.5">Klik kursi yang tersedia (maksimal 6 kursi per transaksi).</p>
                        </div>

                        <!-- Legenda Status Kursi -->
                        <div class="flex flex-wrap items-center gap-3 text-xs font-medium text-on-surface-muted">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-4 h-4 rounded bg-surface border border-border-seat inline-block"></span>
                                <span>Tersedia</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-4 h-4 rounded bg-electric-cyan inline-block"></span>
                                <span>Dipilih</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-4 h-4 rounded bg-border-crisp inline-flex items-center justify-center text-on-surface-muted text-[11px] font-bold">&times;</span>
                                <span>Terisi</span>
                            </span>
                        </div>
                    </div>

                    @if($groupedRows->isNotEmpty())
                        <!-- Rangka Kabin Bus 2-2 -->
                        <div class="max-w-md mx-auto rounded-2xl border-2 border-border-seat bg-canvas p-4 sm:p-5">
                            <!-- Bagian Depan: Pintu Masuk & Supir -->
                            <div class="flex items-center justify-between pb-4 mb-4 border-b border-dashed border-border-seat">
                                <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface border border-border-crisp text-on-surface-muted text-xs font-semibold">
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">sensor_door</span>
                                    <span>Pintu Masuk</span>
                                </div>
                                <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-navy text-white text-xs font-semibold">
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">sports_motorsports</span>
                                    <span>Supir</span>
                                </div>
                            </div>

                            <!-- Baris Kursi 2-2 -->
                            <div id="seatGrid" class="space-y-2.5" role="group" aria-label="Denah kursi bus 2-2">
                                @php
                                    $rowCount = $groupedRows->count();
                                    $midRow = (int) ceil($rowCount / 2);
                                    $rowIndex = 0;
                                @endphp
                                @foreach($groupedRows as $rowNumber => $rowSeats)
                                    @php
                                        $rowIndex++;
                                        $byCol = $rowSeats->keyBy('column');
                                    @endphp
                                    <div class="grid grid-cols-5 gap-2 sm:gap-2.5 items-center">
                                        @foreach([1, 2] as $col)
                                            @if($seat = $byCol->get($col))
                                                @php
                                                    $isOccupied = isset($occupiedLookup[$seat->id]);
                                                    $isPreselected = ! $isOccupied && in_array((int) $seat->id, $oldSeatIds, true);
                                                @endphp
                                                <button type="button"
                                                        data-seat-id="{{ $seat->id }}"
                                                        data-seat-number="{{ $seat->seat_number }}"
                                                        {{ $isOccupied ? 'disabled' : '' }}
                                                        aria-pressed="{{ $isPreselected ? 'true' : 'false' }}"
                                                        aria-label="Kursi {{ $seat->seat_number }} {{ $isOccupied ? 'sudah terisi' : 'tersedia' }}"
                                                        class="seat-btn h-11 sm:h-12 rounded-lg text-xs sm:text-sm font-bold tabular-nums transition flex items-center justify-center {{ $isOccupied ? 'bg-border-crisp text-on-surface-muted cursor-not-allowed' : ($isPreselected ? 'bg-electric-cyan text-white border border-electric-cyan shadow-sm' : 'bg-surface text-on-surface border border-border-seat hover:border-electric-cyan hover:text-electric-cyan-hover') }}">
                                                    {{ $isOccupied ? '×' : $seat->seat_number }}
                                                </button>
                                            @else
                                                <div></div>
                                            @endif
                                        @endforeach

                                        <!-- Lorong Tengah -->
                                        <div class="text-center text-[10px] font-semibold tracking-wider text-on-surface-subtle select-none">
                                            {{ $rowIndex === $midRow ? 'LORONG' : '' }}
                                        </div>

                                        @foreach([3, 4] as $col)
                                            @if($seat = $byCol->get($col))
                                                @php
                                                    $isOccupied = isset($occupiedLookup[$seat->id]);
                                                    $isPreselected = ! $isOccupied && in_array((int) $seat->id, $oldSeatIds, true);
                                                @endphp
                                                <button type="button"
                                                        data-seat-id="{{ $seat->id }}"
                                                        data-seat-number="{{ $seat->seat_number }}"
                                                        {{ $isOccupied ? 'disabled' : '' }}
                                                        aria-pressed="{{ $isPreselected ? 'true' : 'false' }}"
                                                        aria-label="Kursi {{ $seat->seat_number }} {{ $isOccupied ? 'sudah terisi' : 'tersedia' }}"
                                                        class="seat-btn h-11 sm:h-12 rounded-lg text-xs sm:text-sm font-bold tabular-nums transition flex items-center justify-center {{ $isOccupied ? 'bg-border-crisp text-on-surface-muted cursor-not-allowed' : ($isPreselected ? 'bg-electric-cyan text-white border border-electric-cyan shadow-sm' : 'bg-surface text-on-surface border border-border-seat hover:border-electric-cyan hover:text-electric-cyan-hover') }}">
                                                    {{ $isOccupied ? '×' : $seat->seat_number }}
                                                </button>
                                            @else
                                                <div></div>
                                            @endif
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <p id="maxSeatNotice" class="hidden mt-3 text-center text-xs font-semibold text-vibrant-orange">
                            Maksimal 6 kursi dapat dipilih dalam satu transaksi.
                        </p>
                    @else
                        <div class="rounded-control bg-canvas border border-border-crisp p-8 text-center text-sm text-on-surface-muted">
                            Denah kursi untuk armada bus ini belum tersedia. Silakan hubungi admin via WhatsApp.
                        </div>
                    @endif
                </section>

                <!-- Kartu Peta Rute Perjalanan Leaflet + OSRM -->
                <section class="bg-surface rounded-card border border-border-crisp shadow-card p-5 sm:p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="font-headline font-bold text-lg text-on-surface">Peta Rute Perjalanan</h2>
                            <p class="text-xs text-on-surface-muted">Jalur darat Trans-Jawa via Leaflet &amp; OSRM</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-electric-cyan-soft text-on-electric-cyan-soft text-xs font-semibold">
                            Koridor Pulau Jawa
                        </span>
                    </div>

                    <div class="relative isolate z-0 rounded-control overflow-hidden border border-border-crisp bg-canvas">
                        <div id="busRouteMap" class="w-full h-64 sm:h-72 bg-slate-100" aria-label="Peta rute bus {{ $route->origin ?? '' }} ke {{ $route->destination ?? '' }}"></div>

                        @if($route && ($route->distance_km || $route->estimated_duration))
                            <div class="absolute bottom-3 left-3 right-3 sm:right-auto z-[400] inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-surface/95 backdrop-blur-sm border border-border-crisp shadow-sm text-xs font-semibold text-on-surface tabular-nums">
                                <span class="material-symbols-outlined text-[17px] text-route-cobalt shrink-0" aria-hidden="true">directions_bus</span>
                                <span id="routeMapPill">
                                    @if($route->distance_km) Jarak: ~{{ $route->distance_km }} km @endif
                                    @if($route->distance_km && $route->estimated_duration) &bull; @endif
                                    @if($route->estimated_duration) Estimasi: {{ $route->estimated_duration }} @endif
                                </span>
                            </div>
                        @endif
                    </div>

                    @if(! $hasGps)
                        <p class="text-xs text-on-surface-muted">
                            Koordinat terminal belum dilengkapi oleh admin sehingga peta menampilkan titik referensi wilayah Pulau Jawa.
                        </p>
                    @endif
                </section>
            </div>

            <!-- KOLOM KANAN (5 cols): Form Data Penumpang & Checkout -->
            <aside class="lg:col-span-5 lg:sticky lg:top-24 space-y-4 min-w-0">
                <div class="bg-surface rounded-card border border-border-crisp shadow-card p-5 sm:p-6">
                    <h2 class="font-headline font-bold text-lg text-on-surface pb-3 mb-4 border-b border-border-crisp">
                        Data Penumpang &amp; Pemesanan
                    </h2>

                    <!-- Bar Kursi Terpilih -->
                    <div class="mb-5 p-3.5 rounded-control bg-electric-cyan-soft border border-electric-cyan/25 flex items-center justify-between gap-2">
                        <span class="text-xs sm:text-sm font-semibold text-on-electric-cyan-soft">Kursi Dipilih:</span>
                        <span id="selectedSeatsLabel" class="font-headline font-bold text-sm sm:text-base text-on-electric-cyan-soft tabular-nums text-right">
                            Belum dipilih
                        </span>
                    </div>

                    <form action="{{ route('booking.bus.store', $busSchedule) }}"
                          method="POST"
                          id="busBookingForm"
                          class="space-y-4">
                        @csrf

                        <!-- Wadah hidden input seat_ids[] -->
                        <div id="seatInputsContainer"></div>

                        <!-- Info Tanggal & Jam (Read-Only Sesuai Jadwal) -->
                        <div class="grid grid-cols-2 gap-3 text-xs bg-canvas border border-border-crisp rounded-control p-3">
                            <div>
                                <span class="block text-on-surface-muted">Tanggal Berangkat</span>
                                <span class="font-bold text-on-surface tabular-nums">{{ $busSchedule->departure_date->translatedFormat('d M Y') }}</span>
                            </div>
                            <div>
                                <span class="block text-on-surface-muted">Jam Berangkat</span>
                                <span class="font-bold text-on-surface tabular-nums">{{ \Carbon\Carbon::parse($busSchedule->departure_time)->format('H:i') }} WIB</span>
                            </div>
                        </div>

                        <label class="flex flex-col gap-1.5">
                            <span class="text-xs font-semibold text-on-surface">Nama Lengkap Pemesan <span class="text-rose-500">*</span></span>
                            <input type="text"
                                   name="customer_name"
                                   value="{{ old('customer_name') }}"
                                   placeholder="Contoh: Rendy Pratama"
                                   required
                                   class="w-full rounded-control border-border-crisp bg-surface px-3.5 py-2.5 text-sm text-on-surface placeholder:text-on-surface-subtle focus:border-electric-cyan focus:ring-2 focus:ring-electric-cyan-soft">
                        </label>

                        <label class="flex flex-col gap-1.5">
                            <span class="text-xs font-semibold text-on-surface">NIK KTP (16 Digit) <span class="text-rose-500">*</span></span>
                            <input type="text"
                                   name="customer_id_number"
                                   value="{{ old('customer_id_number') }}"
                                   inputmode="numeric"
                                   maxlength="16"
                                   pattern="[0-9]{16}"
                                   placeholder="3578012345670004"
                                   required
                                   class="w-full rounded-control border-border-crisp bg-surface px-3.5 py-2.5 text-sm text-on-surface tabular-nums placeholder:text-on-surface-subtle focus:border-electric-cyan focus:ring-2 focus:ring-electric-cyan-soft">
                        </label>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <label class="flex flex-col gap-1.5 min-w-0">
                                <span class="text-xs font-semibold text-on-surface">Nomor WhatsApp <span class="text-rose-500">*</span></span>
                                <input type="tel"
                                       name="customer_phone"
                                       value="{{ old('customer_phone') }}"
                                       inputmode="tel"
                                       placeholder="0812xxxxxxxx"
                                       required
                                       class="w-full rounded-control border-border-crisp bg-surface px-3.5 py-2.5 text-sm text-on-surface tabular-nums placeholder:text-on-surface-subtle focus:border-electric-cyan focus:ring-2 focus:ring-electric-cyan-soft">
                            </label>

                            <label class="flex flex-col gap-1.5 min-w-0">
                                <span class="text-xs font-semibold text-on-surface">Email <span class="text-on-surface-subtle font-normal">(Opsional)</span></span>
                                <input type="email"
                                       name="customer_email"
                                       value="{{ old('customer_email') }}"
                                       placeholder="rendy@email.com"
                                       class="w-full rounded-control border-border-crisp bg-surface px-3.5 py-2.5 text-sm text-on-surface placeholder:text-on-surface-subtle focus:border-electric-cyan focus:ring-2 focus:ring-electric-cyan-soft">
                            </label>
                        </div>

                        <label class="flex flex-col gap-1.5">
                            <span class="text-xs font-semibold text-on-surface">Terminal / Titik Naik (Sesuai Rute)</span>
                            <input type="text"
                                   name="pickup_address"
                                   value="{{ old('pickup_address', $route->origin ?? '') }}"
                                   placeholder="Contoh: {{ $route->origin ?? 'Terminal Purabaya' }}"
                                   class="w-full rounded-control border-border-crisp bg-surface px-3.5 py-2.5 text-sm text-on-surface placeholder:text-on-surface-subtle focus:border-electric-cyan focus:ring-2 focus:ring-electric-cyan-soft">
                            <span class="text-[11px] text-on-surface-muted">Default mengikuti titik keberangkatan jadwal rute ini.</span>
                        </label>

                        <!-- Input Nama Penumpang Per Kursi (Opsional, Dinamis) -->
                        <div id="passengerNamesWrapper" class="hidden space-y-2 pt-2 border-t border-border-crisp">
                            <p class="text-xs font-semibold text-on-surface">Nama Penumpang per Kursi <span class="text-on-surface-subtle font-normal">(Opsional)</span></p>
                            <div id="passengerNamesContainer" class="space-y-2"></div>
                        </div>

                        <!-- Verifikasi Keamanan (reCAPTCHA v2 atau Fallback Math CAPTCHA) -->
                        <div class="pt-1 space-y-2">
                            @if($captchaEnabled && $recaptchaSiteKey)
                                <div class="overflow-x-auto pb-1">
                                    <div class="g-recaptcha" data-sitekey="{{ $recaptchaSiteKey }}"></div>
                                </div>
                            @else
                                <div class="rounded-control bg-canvas border border-border-crisp p-3.5 space-y-2">
                                    <div class="flex items-center gap-1.5 text-xs font-semibold text-on-surface">
                                        <span class="material-symbols-outlined text-[17px] text-electric-cyan-hover" aria-hidden="true">shield</span>
                                        <span>Verifikasi Keamanan</span>
                                    </div>
                                    <div class="flex flex-col sm:flex-row sm:items-center gap-2.5">
                                        <span class="text-sm font-bold text-on-surface bg-surface border border-border-crisp rounded-lg px-3 py-1.5 tabular-nums shrink-0 text-center">
                                            {{ $mathChallenge['question'] ?? '3 + 4' }} = ?
                                        </span>
                                        <input type="number"
                                               name="captcha_answer"
                                               inputmode="numeric"
                                               required
                                               placeholder="Jawaban"
                                               class="w-full sm:w-32 rounded-control border-border-crisp bg-surface px-3 py-1.5 text-sm tabular-nums focus:border-electric-cyan focus:ring-2 focus:ring-electric-cyan-soft">
                                    </div>
                                </div>
                            @endif
                            @error('captcha')
                                <p class="text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Subtotal Live -->
                        <div class="pt-4 border-t border-border-crisp flex items-center justify-between gap-2">
                            <span id="subtotalFormula" class="text-xs sm:text-sm text-on-surface-muted tabular-nums">
                                0 Kursi &times; Rp {{ number_format($pricePerSeat, 0, ',', '.') }}
                            </span>
                            <span id="subtotalAmount" class="font-headline font-extrabold text-xl sm:text-2xl text-electric-cyan-hover tabular-nums">
                                Rp 0
                            </span>
                        </div>

                        <button type="submit"
                                id="btnSubmitBus"
                                {{ ! $isJavaRoute ? 'disabled' : '' }}
                                class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-control bg-electric-cyan hover:bg-electric-cyan-hover disabled:bg-slate-300 disabled:cursor-not-allowed text-white font-semibold text-sm sm:text-base shadow-sm transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-electric-cyan focus-visible:ring-offset-2">
                            <span>Booking Kursi Sekarang</span>
                            <span aria-hidden="true">&rarr;</span>
                        </button>
                    </form>
                </div>

                <!-- Bantuan WhatsApp -->
                <div class="bg-surface rounded-card border border-border-crisp p-4 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-on-surface">Tanya rute &amp; jadwal bus?</p>
                        <p class="text-[11px] text-on-surface-muted">Admin siap membantu via WhatsApp</p>
                    </div>
                    <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode('Halo Admin Lintang-Rental, saya ingin bertanya tentang rute bus ' . ($route->origin ?? '') . ' - ' . ($route->destination ?? '') . '.') }}"
                       target="_blank" rel="noopener noreferrer"
                       class="shrink-0 inline-flex items-center gap-1.5 px-3 py-2 rounded-control bg-emerald-verified hover:opacity-90 text-navy font-bold text-xs transition">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
                        <span class="tabular-nums">{{ $waDisplay }}</span>
                    </a>
                </div>
            </aside>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // === 1. DENAH KURSI INTERAKTIF 2-2 ===
            const pricePerSeat = {{ json_encode($pricePerSeat) }};
            const maxSeats = 6;
            const seatButtons = document.querySelectorAll('.seat-btn:not([disabled])');
            const selectedSeatsLabel = document.getElementById('selectedSeatsLabel');
            const seatInputsContainer = document.getElementById('seatInputsContainer');
            const passengerWrapper = document.getElementById('passengerNamesWrapper');
            const passengerContainer = document.getElementById('passengerNamesContainer');
            const subtotalFormula = document.getElementById('subtotalFormula');
            const subtotalAmount = document.getElementById('subtotalAmount');
            const maxSeatNotice = document.getElementById('maxSeatNotice');
            const oldPassengerNames = @json(old('passenger_names', []));

            const selected = new Map(); // id => seatNumber
            const passengerDraft = {};
            if (oldPassengerNames && typeof oldPassengerNames === 'object') {
                Object.keys(oldPassengerNames).forEach(k => {
                    passengerDraft[k] = oldPassengerNames[k] || '';
                });
            }

            const baseCls = 'seat-btn h-11 sm:h-12 rounded-lg text-xs sm:text-sm font-bold tabular-nums transition flex items-center justify-center ';
            const availCls = baseCls + 'bg-surface text-on-surface border border-border-seat hover:border-electric-cyan hover:text-electric-cyan-hover';
            const selCls = baseCls + 'bg-electric-cyan text-white border border-electric-cyan shadow-sm';

            function formatRupiah(num) {
                return 'Rp ' + Math.round(num).toLocaleString('id-ID');
            }

            function renderSelection() {
                const entries = Array.from(selected.entries()).sort((a, b) => a[1].localeCompare(b[1], undefined, { numeric: true }));
                selectedSeatsLabel.textContent = entries.length ? entries.map(e => e[1]).join(', ') : 'Belum dipilih';

                seatInputsContainer.innerHTML = '';
                passengerContainer.innerHTML = '';

                entries.forEach(([id, num]) => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'seat_ids[]';
                    input.value = id;
                    seatInputsContainer.appendChild(input);

                    const row = document.createElement('div');
                    row.className = 'flex items-center gap-2';
                    const badge = document.createElement('span');
                    badge.className = 'w-12 text-center py-1.5 rounded-lg bg-electric-cyan-soft text-on-electric-cyan-soft text-xs font-bold tabular-nums shrink-0';
                    badge.textContent = num;

                    const nameInput = document.createElement('input');
                    nameInput.type = 'text';
                    nameInput.name = `passenger_names[${id}]`;
                    nameInput.value = passengerDraft[id] || '';
                    nameInput.placeholder = `Nama penumpang kursi ${num}`;
                    nameInput.className = 'flex-1 min-w-0 rounded-lg border-border-crisp px-3 py-1.5 text-xs focus:border-electric-cyan focus:ring-2 focus:ring-electric-cyan-soft';
                    nameInput.addEventListener('input', () => {
                        passengerDraft[id] = nameInput.value;
                    });

                    row.appendChild(badge);
                    row.appendChild(nameInput);
                    passengerContainer.appendChild(row);
                });

                passengerWrapper.classList.toggle('hidden', entries.length === 0);

                const count = entries.length;
                subtotalFormula.textContent = `${count} Kursi × ${formatRupiah(pricePerSeat)}`;
                subtotalAmount.textContent = formatRupiah(count * pricePerSeat);
            }

            seatButtons.forEach(btn => {
                const id = btn.dataset.seatId;
                const num = btn.dataset.seatNumber;

                if (btn.getAttribute('aria-pressed') === 'true') {
                    selected.set(id, num);
                }

                btn.addEventListener('click', () => {
                    maxSeatNotice.classList.add('hidden');
                    if (selected.has(id)) {
                        selected.delete(id);
                        btn.className = availCls;
                        btn.setAttribute('aria-pressed', 'false');
                    } else {
                        if (selected.size >= maxSeats) {
                            maxSeatNotice.classList.remove('hidden');
                            return;
                        }
                        selected.set(id, num);
                        btn.className = selCls;
                        btn.setAttribute('aria-pressed', 'true');
                    }
                    renderSelection();
                });
            });

            renderSelection();

            const busForm = document.getElementById('busBookingForm');
            if (busForm) {
                busForm.addEventListener('submit', function (e) {
                    if (selected.size === 0) {
                        e.preventDefault();
                        selectedSeatsLabel.textContent = 'Pilih minimal 1 kursi!';
                        document.getElementById('seatGrid')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                });
            }

            // === 2. PETA RUTE INTERAKTIF LEAFLET + OSRM (#2563EB) ===
            const mapEl = document.getElementById('busRouteMap');
            if (!mapEl || typeof L === 'undefined') return;

            const originLat = {{ json_encode($route->origin_lat ? (float) $route->origin_lat : null) }};
            const originLng = {{ json_encode($route->origin_lng ? (float) $route->origin_lng : null) }};
            const destLat = {{ json_encode($route->destination_lat ? (float) $route->destination_lat : null) }};
            const destLng = {{ json_encode($route->destination_lng ? (float) $route->destination_lng : null) }};
            const originLabel = @json($route->origin ?? 'Asal');
            const destLabel = @json($route->destination ?? 'Tujuan');

            const map = L.map('busRouteMap', { scrollWheelZoom: false }).setView([-7.45, 110.85], 7);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            if (originLat !== null && originLng !== null && destLat !== null && destLng !== null) {
                const originMarker = L.circleMarker([originLat, originLng], {
                    radius: 8,
                    fillColor: '#0284C7',
                    color: '#FFFFFF',
                    weight: 3,
                    opacity: 1,
                    fillOpacity: 1
                }).addTo(map).bindPopup('<strong>Titik Asal:</strong><br>' + originLabel);

                const destMarker = L.circleMarker([destLat, destLng], {
                    radius: 8,
                    fillColor: '#F97316',
                    color: '#FFFFFF',
                    weight: 3,
                    opacity: 1,
                    fillOpacity: 1
                }).addTo(map).bindPopup('<strong>Titik Tujuan:</strong><br>' + destLabel);

                const fallbackLine = L.polyline([[originLat, originLng], [destLat, destLng]], {
                    color: '#2563EB',
                    weight: 4,
                    dashArray: '8, 8'
                });

                const osrmUrl = `https://router.project-osrm.org/route/v1/driving/${originLng},${originLat};${destLng},${destLat}?overview=full&geometries=geojson`;
                fetch(osrmUrl)
                    .then(r => r.json())
                    .then(json => {
                        if (json.code === 'Ok' && json.routes && json.routes.length > 0) {
                            const routeLine = L.geoJSON(json.routes[0].geometry, {
                                style: { color: '#2563EB', weight: 5, opacity: 0.92 }
                            }).addTo(map);
                            map.fitBounds(routeLine.getBounds(), { padding: [36, 36] });
                        } else {
                            fallbackLine.addTo(map);
                            map.fitBounds(fallbackLine.getBounds(), { padding: [36, 36] });
                        }
                    })
                    .catch(() => {
                        fallbackLine.addTo(map);
                        map.fitBounds(fallbackLine.getBounds(), { padding: [36, 36] });
                    });

                originMarker.openPopup();
            }
        });
    </script>
@endpush
