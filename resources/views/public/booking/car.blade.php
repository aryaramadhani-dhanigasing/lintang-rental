@extends('layouts.public')

@section('title', 'Sewa ' . $vehicle->name . ' — Lintang-Rental')
@section('load_recaptcha', '1')

@section('content')
    @php
        $poolAddress = $business['pool_address'] ?? 'Jl. Letjen Sutoyo (JPVH+5J4), Krajan Kulon, Waru — Area Terminal Purabaya (Bungurasih), Perbatasan Surabaya Selatan – Sidoarjo, Jawa Timur';
        $poolLat = $business['pool_lat'] ?? -7.357114;
        $poolLng = $business['pool_lng'] ?? 112.729093;
        $poolMapsUrl = $business['pool_maps_url'] ?? 'https://maps.app.goo.gl/NwZTaP69AHjS6C6V7';
        $carPhotoUrl = $vehicle->photo ? \Illuminate\Support\Facades\Storage::url($vehicle->photo) : null;
        $facilities = is_array($vehicle->facilities ?? null) ? $vehicle->facilities : [];
        $defaultStart = old('start_date', date('Y-m-d'));
        $defaultEnd = old('end_date', date('Y-m-d'));
        $defaultHandover = old('handover_method', 'garage_pickup');
        $waNumber = $business['whatsapp_number'] ?? '6283825265732';
        $waDisplay = $business['whatsapp_display'] ?? '0838-2526-5732';
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 pb-16">
        <!-- Breadcrumb & 3-Step Horizontal Stepper -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-xs sm:text-sm text-on-surface-muted">
                <a href="{{ route('home') }}" class="hover:text-electric-cyan-hover font-medium transition">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('home') }}#katalog-mobil" class="hover:text-electric-cyan-hover font-medium transition">Sewa Mobil</a>
                <span aria-hidden="true">/</span>
                <span class="font-semibold text-on-surface truncate">{{ $vehicle->name }}</span>
            </nav>

            <!-- Stepper 3 Langkah -->
            <ol class="flex items-center gap-2 sm:gap-3 text-xs font-semibold overflow-x-auto pb-1 md:pb-0">
                <li class="inline-flex items-center gap-2 shrink-0">
                    <span class="w-6 h-6 rounded-full bg-electric-cyan text-white inline-flex items-center justify-center tabular-nums">1</span>
                    <span class="text-on-surface">Isi Data Sewa</span>
                </li>
                <li class="w-6 sm:w-8 h-px bg-border-seat shrink-0" aria-hidden="true"></li>
                <li class="inline-flex items-center gap-2 shrink-0 text-on-surface-subtle">
                    <span class="w-6 h-6 rounded-full bg-border-crisp text-on-surface-muted inline-flex items-center justify-center tabular-nums">2</span>
                    <span>Pembayaran</span>
                </li>
                <li class="w-6 sm:w-8 h-px bg-border-seat shrink-0" aria-hidden="true"></li>
                <li class="inline-flex items-center gap-2 shrink-0 text-on-surface-subtle">
                    <span class="w-6 h-6 rounded-full bg-border-crisp text-on-surface-muted inline-flex items-center justify-center tabular-nums">3</span>
                    <span>E-Ticket</span>
                </li>
            </ol>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-card bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800">
                <div class="flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-[20px] text-rose-600 shrink-0 mt-0.5" aria-hidden="true">error</span>
                    <div class="space-y-1">
                        <p class="font-semibold">Mohon periksa kembali isian formulir Anda:</p>
                        <ul class="list-disc list-inside text-xs space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <!-- Layout 12 Kolom Asimetris (7 Form / 5 Ringkasan) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- KOLOM KIRI (7 cols): Form Data Penyewaan -->
            <section class="lg:col-span-7 bg-surface rounded-card border border-border-crisp shadow-card p-5 sm:p-7 min-w-0">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-verified-soft text-on-emerald-verified-soft text-xs font-semibold mb-4">
                    <span class="w-2 h-2 rounded-full bg-emerald-verified" aria-hidden="true"></span>
                    <span>Khusus Layanan Sewa Mobil Area Kota Surabaya &amp; Sekitarnya</span>
                </span>

                <h1 class="font-headline font-extrabold text-2xl sm:text-3xl text-on-surface">Lengkapi Data Penyewaan</h1>
                <p class="text-sm text-on-surface-muted mt-1.5 leading-relaxed">
                    Pemesanan langsung dengan verifikasi Kode Booking unik. Pastikan nomor WhatsApp aktif untuk menerima instruksi pembayaran dan E-Ticket.
                </p>

                <form action="{{ route('booking.car.store', $vehicle) }}"
                      method="POST"
                      id="carBookingForm"
                      class="mt-6 space-y-7">
                    @csrf

                    <!-- Section A: Durasi Sewa -->
                    <div class="space-y-4">
                        <h2 class="font-headline font-bold text-base sm:text-lg text-on-surface pb-2 border-b border-border-crisp">
                            Durasi Sewa
                        </h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <label class="flex flex-col gap-1.5 min-w-0">
                                <span class="text-xs font-semibold text-on-surface">Tanggal Mulai Sewa <span class="text-rose-500">*</span></span>
                                <input type="date"
                                       id="start_date"
                                       name="start_date"
                                       value="{{ $defaultStart }}"
                                       min="{{ date('Y-m-d') }}"
                                       required
                                       class="w-full rounded-control border-border-crisp bg-surface px-3.5 py-2.5 text-sm text-on-surface tabular-nums focus:border-electric-cyan focus:ring-2 focus:ring-electric-cyan-soft">
                                @error('start_date')
                                    <span class="text-xs text-rose-600">{{ $message }}</span>
                                @enderror
                            </label>

                            <label class="flex flex-col gap-1.5 min-w-0">
                                <span class="text-xs font-semibold text-on-surface">Tanggal Selesai Sewa <span class="text-rose-500">*</span></span>
                                <input type="date"
                                       id="end_date"
                                       name="end_date"
                                       value="{{ $defaultEnd }}"
                                       min="{{ date('Y-m-d') }}"
                                       required
                                       class="w-full rounded-control border-border-crisp bg-surface px-3.5 py-2.5 text-sm text-on-surface tabular-nums focus:border-electric-cyan focus:ring-2 focus:ring-electric-cyan-soft">
                                @error('end_date')
                                    <span class="text-xs text-rose-600">{{ $message }}</span>
                                @enderror
                            </label>
                        </div>

                        <!-- Banner Total Durasi Otomatis -->
                        <div class="rounded-control bg-electric-cyan-soft border border-electric-cyan/25 px-4 py-3 flex items-center gap-2.5 text-sm text-on-electric-cyan-soft">
                            <span class="material-symbols-outlined text-[18px] text-electric-cyan-hover shrink-0" aria-hidden="true">info</span>
                            <span class="font-semibold tabular-nums" id="durationBadge">Total Durasi Sewa: 1 Hari</span>
                        </div>

                        <!-- Peringatan Bentrok Tanggal Client-Side -->
                        <div id="conflictWarning" class="hidden rounded-control bg-vibrant-orange-soft border border-vibrant-orange/30 px-4 py-3 text-xs text-on-vibrant-orange-soft">
                            <span class="font-semibold">Perhatian:</span> Rentang tanggal yang Anda pilih bertabrakan dengan jadwal sewa lain. Silakan pilih tanggal yang tersedia.
                        </div>

                        @if($bookedRanges->isNotEmpty())
                            <div class="text-xs text-on-surface-muted bg-canvas border border-border-crisp rounded-control p-3 space-y-1.5">
                                <p class="font-semibold text-on-surface">Jadwal unit ini yang sudah terpesan:</p>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($bookedRanges as $range)
                                        <span class="px-2.5 py-1 rounded-md bg-slate-200 text-slate-700 font-medium tabular-nums">
                                            {{ \Carbon\Carbon::parse($range['start'])->translatedFormat('d M') }}
                                            @if($range['end'] !== $range['start'])
                                                &ndash; {{ \Carbon\Carbon::parse($range['end'])->translatedFormat('d M Y') }}
                                            @else
                                                {{ \Carbon\Carbon::parse($range['start'])->format('Y') }}
                                            @endif
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Section B: Identitas Penyewa -->
                    <div class="space-y-4">
                        <h2 class="font-headline font-bold text-base sm:text-lg text-on-surface pb-2 border-b border-border-crisp">
                            Identitas Penyewa
                        </h2>

                        <label class="flex flex-col gap-1.5">
                            <span class="text-xs font-semibold text-on-surface">Nama Lengkap (Sesuai KTP) <span class="text-rose-500">*</span></span>
                            <input type="text"
                                   name="customer_name"
                                   value="{{ old('customer_name') }}"
                                   placeholder="Contoh: Rendy Pratama"
                                   required
                                   class="w-full rounded-control border-border-crisp bg-surface px-3.5 py-2.5 text-sm text-on-surface placeholder:text-on-surface-subtle focus:border-electric-cyan focus:ring-2 focus:ring-electric-cyan-soft">
                            @error('customer_name')
                                <span class="text-xs text-rose-600">{{ $message }}</span>
                            @enderror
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
                            <span class="text-[11px] text-on-surface-muted">Digunakan untuk verifikasi serah terima unit dan pelacakan pesanan.</span>
                            @error('customer_id_number')
                                <span class="text-xs text-rose-600">{{ $message }}</span>
                            @enderror
                        </label>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <label class="flex flex-col gap-1.5 min-w-0">
                                <span class="text-xs font-semibold text-on-surface">Nomor WhatsApp Aktif <span class="text-rose-500">*</span></span>
                                <input type="tel"
                                       name="customer_phone"
                                       value="{{ old('customer_phone') }}"
                                       inputmode="tel"
                                       placeholder="0812xxxxxxxx"
                                       required
                                       class="w-full rounded-control border-border-crisp bg-surface px-3.5 py-2.5 text-sm text-on-surface tabular-nums placeholder:text-on-surface-subtle focus:border-electric-cyan focus:ring-2 focus:ring-electric-cyan-soft">
                                @error('customer_phone')
                                    <span class="text-xs text-rose-600">{{ $message }}</span>
                                @enderror
                            </label>

                            <label class="flex flex-col gap-1.5 min-w-0">
                                <span class="text-xs font-semibold text-on-surface">Alamat Email <span class="text-on-surface-subtle font-normal">(Opsional)</span></span>
                                <input type="email"
                                       name="customer_email"
                                       value="{{ old('customer_email') }}"
                                       placeholder="rendy@email.com"
                                       class="w-full rounded-control border-border-crisp bg-surface px-3.5 py-2.5 text-sm text-on-surface placeholder:text-on-surface-subtle focus:border-electric-cyan focus:ring-2 focus:ring-electric-cyan-soft">
                                @error('customer_email')
                                    <span class="text-xs text-rose-600">{{ $message }}</span>
                                @enderror
                            </label>
                        </div>
                    </div>

                    <!-- Section C: Metode Serah Terima Unit (2 Radio Card Interaktif) -->
                    <div class="space-y-4">
                        <h2 class="font-headline font-bold text-base sm:text-lg text-on-surface pb-2 border-b border-border-crisp">
                            Metode Serah Terima Unit
                        </h2>

                        <div class="space-y-3" id="handoverOptions">
                            <!-- Opsi 1: Ambil di Garasi Pusat -->
                            <label id="cardGarage"
                                   class="flex items-start gap-3.5 p-4 rounded-control border cursor-pointer transition {{ $defaultHandover === 'garage_pickup' ? 'border-electric-cyan bg-electric-cyan-soft/40 ring-1 ring-electric-cyan' : 'border-border-crisp bg-surface hover:border-electric-cyan/60' }}">
                                <input type="radio"
                                       name="handover_method"
                                       value="garage_pickup"
                                       {{ $defaultHandover === 'garage_pickup' ? 'checked' : '' }}
                                       class="mt-1 text-electric-cyan focus:ring-electric-cyan">
                                <div class="space-y-1 min-w-0">
                                    <span class="block text-sm font-bold text-on-surface">Ambil di Garasi Pusat</span>
                                    <span class="block text-xs text-on-surface-muted leading-relaxed">
                                        {{ $poolAddress }} (<span class="tabular-nums">{{ $poolLat }}, {{ $poolLng }}</span>)
                                    </span>
                                    <a href="{{ $poolMapsUrl }}" target="_blank" rel="noopener noreferrer"
                                       onclick="event.stopPropagation();"
                                       class="inline-flex items-center gap-1 text-xs font-semibold text-electric-cyan-hover hover:underline pt-0.5">
                                        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">map</span>
                                        <span>Lihat Lokasi di Google Maps ↗</span>
                                    </a>
                                </div>
                            </label>

                            <!-- Opsi 2: Layanan Antar-Jemput Khusus Area Surabaya -->
                            <label id="cardDelivery"
                                   class="flex items-start gap-3.5 p-4 rounded-control border cursor-pointer transition {{ $defaultHandover === 'surabaya_delivery' ? 'border-electric-cyan bg-electric-cyan-soft/40 ring-1 ring-electric-cyan' : 'border-border-crisp bg-surface hover:border-electric-cyan/60' }}">
                                <input type="radio"
                                       name="handover_method"
                                       value="surabaya_delivery"
                                       {{ $defaultHandover === 'surabaya_delivery' ? 'checked' : '' }}
                                       class="mt-1 text-electric-cyan focus:ring-electric-cyan">
                                <div class="space-y-1 min-w-0">
                                    <span class="block text-sm font-bold text-on-surface">Layanan Antar-Jemput (Khusus Area Surabaya)</span>
                                    <span class="block text-xs text-on-surface-muted leading-relaxed">
                                        Unit diantarkan langsung ke alamat Anda di wilayah Kota Surabaya, termasuk area Waru / Terminal Purabaya dan Bandara Juanda.
                                    </span>
                                </div>
                            </label>
                        </div>
                        @error('handover_method')
                            <span class="text-xs text-rose-600">{{ $message }}</span>
                        @enderror

                        <!-- Input Alamat Kondisional (muncul saat surabaya_delivery dipilih) -->
                        <div id="deliveryAddressWrapper" class="{{ $defaultHandover === 'surabaya_delivery' ? '' : 'hidden' }} space-y-1.5">
                            <label for="pickup_address" class="block text-xs font-semibold text-on-surface">
                                Alamat Lengkap Penjemputan / Pengantaran <span class="text-rose-500">*</span>
                            </label>
                            <textarea id="pickup_address"
                                      name="pickup_address"
                                      rows="3"
                                      {{ $defaultHandover === 'surabaya_delivery' ? 'required' : '' }}
                                      placeholder="Contoh: Jl. Dharmawangsa No. 45, Gubeng, Surabaya (atau Terminal 1 Bandara Juanda, Waru)"
                                      class="w-full rounded-control border-border-crisp bg-surface px-3.5 py-2.5 text-sm text-on-surface placeholder:text-on-surface-subtle focus:border-electric-cyan focus:ring-2 focus:ring-electric-cyan-soft">{{ old('pickup_address') }}</textarea>
                            <p class="text-[11px] text-on-surface-muted">
                                Wajib berada di wilayah <strong>Kota Surabaya</strong> (termasuk area Waru / Terminal Purabaya / Bandara Juanda).
                            </p>
                            @error('pickup_address')
                                <span class="text-xs text-rose-600">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Section D: Verifikasi Keamanan (reCAPTCHA v2 atau Fallback Math CAPTCHA) -->
                    <div class="space-y-2">
                        @if($captchaEnabled && $recaptchaSiteKey)
                            <div class="overflow-x-auto pb-1">
                                <div class="g-recaptcha" data-sitekey="{{ $recaptchaSiteKey }}"></div>
                            </div>
                        @else
                            <div class="rounded-control bg-canvas border border-border-crisp p-4 space-y-2.5">
                                <div class="flex items-center gap-2 text-xs font-semibold text-on-surface">
                                    <span class="material-symbols-outlined text-[18px] text-electric-cyan-hover" aria-hidden="true">shield</span>
                                    <span>Verifikasi Keamanan</span>
                                </div>
                                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                                    <span class="text-sm font-bold text-on-surface bg-surface border border-border-crisp rounded-lg px-3.5 py-2 tabular-nums shrink-0 text-center">
                                        Berapa hasil dari {{ $mathChallenge['question'] ?? '3 + 4' }} ?
                                    </span>
                                    <input type="number"
                                           name="captcha_answer"
                                           inputmode="numeric"
                                           required
                                           placeholder="Masukkan jawaban"
                                           class="w-full sm:w-40 rounded-control border-border-crisp bg-surface px-3.5 py-2 text-sm tabular-nums focus:border-electric-cyan focus:ring-2 focus:ring-electric-cyan-soft">
                                </div>
                            </div>
                        @endif
                        @error('captcha')
                            <p class="text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-control bg-electric-cyan hover:bg-electric-cyan-hover text-white font-semibold text-sm sm:text-base shadow-sm transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-electric-cyan focus-visible:ring-offset-2">
                        <span>Lanjut ke Pembayaran</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </form>
            </section>

            <!-- KOLOM KANAN (5 cols): Ringkasan Sewa Mobil (Sticky Desktop) -->
            <aside class="lg:col-span-5 lg:sticky lg:top-24 space-y-4 min-w-0">
                <div class="bg-surface rounded-card border border-border-crisp shadow-card p-5 sm:p-6 space-y-5">
                    <h2 class="font-headline font-bold text-lg text-on-surface pb-3 border-b border-border-crisp">
                        Ringkasan Sewa Mobil
                    </h2>

                    <div class="flex items-start gap-4">
                        <div class="w-24 sm:w-28 aspect-video rounded-lg bg-slate-100 overflow-hidden shrink-0 border border-border-crisp">
                            @if($carPhotoUrl)
                                <img src="{{ $carPhotoUrl }}"
                                     alt="{{ $vehicle->name }}"
                                     class="w-full h-full object-cover"
                                     onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
                                <div class="hidden w-full h-full flex items-center justify-center text-on-surface-subtle">
                                    <span class="material-symbols-outlined text-[28px]" aria-hidden="true">directions_car</span>
                                </div>
                            @else
                                <div class="w-full h-full flex items-center justify-center text-on-surface-subtle">
                                    <span class="material-symbols-outlined text-[28px]" aria-hidden="true">directions_car</span>
                                </div>
                            @endif
                        </div>

                        <div class="min-w-0">
                            <h3 class="font-headline font-bold text-base text-on-surface">{{ $vehicle->name }}</h3>
                            <p class="text-xs text-on-surface-muted tabular-nums mt-0.5">Plat Nomor: {{ $vehicle->plate_number }}</p>
                            <div class="mt-2 flex flex-wrap gap-1.5">
                                <span class="px-2 py-0.5 rounded-md bg-canvas border border-border-crisp text-[11px] font-semibold text-on-surface-muted tabular-nums">
                                    Kapasitas {{ $vehicle->capacity }} Orang
                                </span>
                                @if($vehicle->category)
                                    <span class="px-2 py-0.5 rounded-md bg-electric-cyan-soft text-[11px] font-semibold text-on-electric-cyan-soft">
                                        {{ $vehicle->category->name }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($facilities)
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($facilities as $facility)
                                <span class="px-2.5 py-1 rounded-lg bg-canvas border border-border-crisp text-[11px] font-medium text-on-surface-muted">
                                    {{ $facility }}
                                </span>
                            @endforeach
                        </div>
                    @endif

                    <div class="pt-4 border-t border-border-crisp space-y-2.5 text-sm">
                        <div class="flex items-center justify-between gap-2 text-on-surface-muted">
                            <span id="summaryFormula" class="tabular-nums">
                                Rp {{ number_format($vehicle->price_per_day, 0, ',', '.') }} &times; 1 Hari
                            </span>
                            <span id="summarySubtotal" class="font-semibold text-on-surface tabular-nums">
                                Rp {{ number_format($vehicle->price_per_day, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-2 text-on-surface-muted">
                            <span>Metode Serah Terima</span>
                            <span id="summaryHandover" class="font-semibold text-on-surface text-right text-xs">
                                {{ $defaultHandover === 'surabaya_delivery' ? 'Antar-Jemput Surabaya' : 'Ambil di Garasi Pusat' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-2 text-on-surface-muted">
                            <span>Biaya Admin</span>
                            <span class="px-2 py-0.5 rounded-md bg-emerald-verified-soft text-on-emerald-verified-soft text-xs font-semibold">
                                Gratis
                            </span>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-border-crisp flex items-center justify-between gap-2">
                        <span class="font-headline font-bold text-base text-on-surface">Total Pembayaran</span>
                        <span id="summaryTotal" class="font-headline font-extrabold text-xl sm:text-2xl text-electric-cyan-hover tabular-nums">
                            Rp {{ number_format($vehicle->price_per_day, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="pt-3 border-t border-border-crisp flex items-center gap-2 text-xs text-emerald-verified font-medium">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">verified</span>
                        <span>Unit dicek sebelum serah terima &bull; Konfirmasi cepat</span>
                    </div>
                </div>

                <!-- Bantuan WhatsApp -->
                <div class="bg-surface rounded-card border border-border-crisp p-4 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-on-surface">Butuh bantuan sewa unit ini?</p>
                        <p class="text-[11px] text-on-surface-muted">Admin siap membantu via WhatsApp</p>
                    </div>
                    <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode('Halo Admin Lintang-Rental, saya ingin bertanya tentang sewa mobil ' . $vehicle->name . '.') }}"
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
            const pricePerDay = {{ json_encode((float) $vehicle->price_per_day) }};
            const bookedRanges = @json($bookedRanges);

            const startInput = document.getElementById('start_date');
            const endInput = document.getElementById('end_date');
            const durationBadge = document.getElementById('durationBadge');
            const summaryFormula = document.getElementById('summaryFormula');
            const summarySubtotal = document.getElementById('summarySubtotal');
            const summaryTotal = document.getElementById('summaryTotal');
            const conflictWarning = document.getElementById('conflictWarning');

            const handoverRadios = document.querySelectorAll('input[name="handover_method"]');
            const cardGarage = document.getElementById('cardGarage');
            const cardDelivery = document.getElementById('cardDelivery');
            const deliveryWrapper = document.getElementById('deliveryAddressWrapper');
            const pickupAddressInput = document.getElementById('pickup_address');
            const summaryHandover = document.getElementById('summaryHandover');

            function formatRupiah(amount) {
                return 'Rp ' + Math.round(amount).toLocaleString('id-ID');
            }

            function updatePricing() {
                if (!startInput.value) return;

                if (!endInput.value || endInput.value < startInput.value) {
                    endInput.value = startInput.value;
                }
                endInput.min = startInput.value;

                const start = new Date(startInput.value + 'T00:00:00');
                const end = new Date(endInput.value + 'T00:00:00');
                const diffDays = Math.max(1, Math.round((end - start) / 86400000) + 1);
                const total = diffDays * pricePerDay;

                durationBadge.textContent = 'Total Durasi Sewa: ' + diffDays + ' Hari';
                summaryFormula.textContent = formatRupiah(pricePerDay) + ' × ' + diffDays + ' Hari';
                summarySubtotal.textContent = formatRupiah(total);
                summaryTotal.textContent = formatRupiah(total);

                const hasConflict = bookedRanges.some(range => {
                    return startInput.value <= range.end && endInput.value >= range.start;
                });
                conflictWarning.classList.toggle('hidden', !hasConflict);
            }

            function updateHandoverUI() {
                const selected = document.querySelector('input[name="handover_method"]:checked')?.value || 'garage_pickup';
                const activeCls = 'flex items-start gap-3.5 p-4 rounded-control border cursor-pointer transition border-electric-cyan bg-electric-cyan-soft/40 ring-1 ring-electric-cyan';
                const inactiveCls = 'flex items-start gap-3.5 p-4 rounded-control border cursor-pointer transition border-border-crisp bg-surface hover:border-electric-cyan/60';

                if (selected === 'surabaya_delivery') {
                    cardDelivery.className = activeCls;
                    cardGarage.className = inactiveCls;
                    deliveryWrapper.classList.remove('hidden');
                    pickupAddressInput.required = true;
                    summaryHandover.textContent = 'Antar-Jemput Surabaya';
                } else {
                    cardGarage.className = activeCls;
                    cardDelivery.className = inactiveCls;
                    deliveryWrapper.classList.add('hidden');
                    pickupAddressInput.required = false;
                    summaryHandover.textContent = 'Ambil di Garasi Pusat';
                }
            }

            startInput.addEventListener('change', updatePricing);
            endInput.addEventListener('change', updatePricing);
            handoverRadios.forEach(radio => radio.addEventListener('change', updateHandoverUI));

            updatePricing();
            updateHandoverUI();
        });
    </script>
@endpush
