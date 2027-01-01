@extends('layouts.public')

@section('title', 'Pembayaran & Konfirmasi — ' . $booking->booking_code . ' | Lintang-Rental')

@if($midtransConfigured && $midtransClientKey)
    @push('head')
        <script src="{{ $midtransSnapJsUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
    @endpush
@endif

@section('content')
    @php
        $payment = $booking->payment;
        $paymentStatus = $payment->payment_status ?? 'pending';
        $bookingStatus = $booking->status;
        $waNumber = $business['whatsapp_number'] ?? '6283825265732';
        $waDisplay = $business['whatsapp_display'] ?? '0838-2526-5732';
        $waMessage = "Halo Admin Lintang-Rental, saya ingin konfirmasi / bertanya mengenai pesanan dengan Kode Booking {$booking->booking_code} atas nama {$booking->customer_name}.";
        $waUrl = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($waMessage);

        $isPaidOrDone = in_array($bookingStatus, ['paid', 'verified', 'confirmed', 'completed'], true)
            || in_array($paymentStatus, ['paid', 'verified'], true);
        $isWaiting = in_array($bookingStatus, ['waiting_verification'], true)
            || in_array($paymentStatus, ['waiting_verification', 'pending_verification'], true);
        $isClosed = in_array($bookingStatus, ['cancelled', 'rejected'], true);

        $statusMeta = match (true) {
            $isPaidOrDone => [
                'label' => 'Pembayaran Lunas / Terverifikasi',
                'bg' => 'bg-emerald-verified-soft',
                'text' => 'text-on-emerald-verified-soft',
                'dot' => 'bg-emerald-verified',
            ],
            $isWaiting => [
                'label' => 'Menunggu Verifikasi Admin',
                'bg' => 'bg-vibrant-orange-soft',
                'text' => 'text-on-vibrant-orange-soft',
                'dot' => 'bg-vibrant-orange',
            ],
            $isClosed => [
                'label' => $bookingStatus === 'rejected' ? 'Pesanan Ditolak' : 'Pesanan Dibatalkan',
                'bg' => 'bg-rose-100',
                'text' => 'text-rose-800',
                'dot' => 'bg-rose-500',
            ],
            default => [
                'label' => 'Menunggu Pembayaran',
                'bg' => 'bg-vibrant-orange-soft',
                'text' => 'text-on-vibrant-orange-soft',
                'dot' => 'bg-vibrant-orange',
            ],
        };

        $orderSummary = $booking->booking_type === 'bus_ticket' && $booking->busSchedule
            ? trim(($booking->busSchedule->route->origin ?? '-') . ' → ' . ($booking->busSchedule->route->destination ?? '-') . ' • Kursi ' . ($booking->bookingSeats->pluck('busSeat.seat_number')->filter()->implode(', ') ?: '-'))
            : trim(($booking->vehicle->name ?? 'Sewa Mobil') . ' • ' . $booking->total_days . ' Hari');

        $grossAmount = (int) round((float) $booking->total_price);
        $defaultTab = old('payment_tab', ($payment && $payment->proof_image && ! $isPaidOrDone) ? 'manual' : 'midtrans');
    @endphp

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 pb-16 space-y-6"
         id="checkoutRoot"
         data-token-url="{{ route('booking.checkout.midtrans.token', $booking->booking_code) }}"
         data-verify-url="{{ route('booking.checkout.midtrans.verify', $booking->booking_code) }}"
         data-csrf="{{ csrf_token() }}"
         data-midtrans-configured="{{ $midtransConfigured ? '1' : '0' }}"
         data-default-tab="{{ $defaultTab }}">

        <!-- Notifikasi Flash -->
        @if (session('success'))
            <div class="rounded-card bg-emerald-verified-soft border border-emerald-verified/30 p-4 text-sm text-on-emerald-verified-soft flex items-start gap-2.5">
                <span class="material-symbols-outlined text-[20px] text-emerald-verified shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-card bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800 flex items-start gap-2.5">
                <span class="material-symbols-outlined text-[20px] text-rose-600 shrink-0 mt-0.5" aria-hidden="true">error</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-card bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800">
                <ul class="list-disc list-inside space-y-1 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Banner Status & Kode Booking -->
        <section class="bg-surface rounded-card border border-border-crisp shadow-card p-5 sm:p-6 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="min-w-0">
                    <span class="block text-xs font-semibold text-on-surface-muted">Kode Booking Unik Anda</span>
                    <div class="flex flex-wrap items-center gap-2.5 mt-1">
                        <h1 class="font-headline font-extrabold text-xl sm:text-2xl text-on-surface tabular-nums break-all">
                            {{ $booking->booking_code }}
                        </h1>
                        <button type="button"
                                data-copy="{{ $booking->booking_code }}"
                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-canvas border border-border-crisp hover:border-electric-cyan text-on-surface-muted text-xs font-semibold transition">
                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">content_copy</span>
                            <span class="copy-label">Salin</span>
                        </button>
                    </div>
                </div>

                <span id="statusBadge"
                      class="inline-flex items-center gap-2 self-start sm:self-center px-3.5 py-1.5 rounded-full {{ $statusMeta['bg'] }} {{ $statusMeta['text'] }} text-xs font-semibold shrink-0">
                    <span class="w-2 h-2 rounded-full {{ $statusMeta['dot'] }}" aria-hidden="true"></span>
                    <span>{{ $statusMeta['label'] }}</span>
                </span>
            </div>

            <p class="text-xs sm:text-sm text-on-surface-muted leading-relaxed">
                Simpan Kode Booking di atas untuk memantau status pembayaran dan mencetak E-Ticket melalui menu
                <a href="{{ route('booking.track', ['booking_code' => $booking->booking_code]) }}" class="text-electric-cyan-hover font-semibold hover:underline">Lacak Pesanan</a>.
            </p>

            <!-- Ringkasan Singkat Pemesan -->
            <div class="pt-3 border-t border-border-crisp grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                <div>
                    <span class="block text-on-surface-muted">Nama Pemesan</span>
                    <span class="font-semibold text-on-surface">{{ $booking->customer_name }}</span>
                </div>
                <div>
                    <span class="block text-on-surface-muted">Layanan</span>
                    <span class="font-semibold text-on-surface">{{ $booking->booking_type === 'bus_ticket' ? 'Tiket Bus Pulau Jawa' : 'Sewa Mobil Surabaya' }}</span>
                </div>
                <div>
                    <span class="block text-on-surface-muted">Tanggal</span>
                    <span class="font-semibold text-on-surface tabular-nums">
                        {{ $booking->start_date->translatedFormat('d M Y') }}
                        @if($booking->end_date && $booking->end_date->ne($booking->start_date))
                            &ndash; {{ $booking->end_date->translatedFormat('d M Y') }}
                        @endif
                    </span>
                </div>
            </div>
        </section>

        @if ($isPaidOrDone)
            <!-- Kartu Pembayaran Lunas -->
            <section class="bg-surface rounded-card border border-emerald-verified/40 shadow-card p-6 text-center space-y-4">
                <div class="mx-auto w-14 h-14 rounded-full bg-emerald-verified-soft text-emerald-verified inline-flex items-center justify-center">
                    <span class="material-symbols-outlined text-[32px]" aria-hidden="true">verified</span>
                </div>
                <div class="space-y-1">
                    <h2 class="font-headline font-bold text-xl text-on-surface">Pembayaran Telah Lunas</h2>
                    <p class="text-sm text-on-surface-muted">
                        Terima kasih, pesanan <strong>{{ $booking->booking_code }}</strong> sudah terverifikasi. E-Ticket Anda siap dibuka dan dicetak.
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
                    <a href="{{ route('booking.track', ['booking_code' => $booking->booking_code]) }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-control bg-electric-cyan hover:bg-electric-cyan-hover text-white font-semibold text-sm shadow-sm transition">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">confirmation_number</span>
                        <span>Buka E-Ticket Saya</span>
                    </a>
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-control bg-emerald-verified hover:opacity-90 text-navy font-bold text-sm shadow-sm transition">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
                        <span class="tabular-nums">WhatsApp Admin ({{ $waDisplay }})</span>
                    </a>
                </div>
            </section>
        @elseif (! $isClosed)
            <!-- Kartu Dual Payment -->
            <section class="bg-surface rounded-card border border-border-crisp shadow-card p-5 sm:p-6 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-border-crisp">
                    <h2 class="font-headline font-bold text-lg text-on-surface">Pilih Metode Pembayaran</h2>
                    <span class="text-xs sm:text-sm text-on-surface-muted tabular-nums">{{ $orderSummary }}</span>
                </div>

                <!-- Kotak Total Tagihan -->
                <div class="rounded-control bg-electric-cyan-soft border border-electric-cyan/25 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <span class="block text-xs font-semibold text-on-electric-cyan-soft">Total Tagihan</span>
                        <span class="block font-headline font-extrabold text-2xl sm:text-3xl text-on-electric-cyan-soft tabular-nums mt-0.5">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </span>
                    </div>
                    <button type="button"
                            data-copy="{{ $grossAmount }}"
                            class="self-start sm:self-center inline-flex items-center gap-1.5 px-4 py-2.5 rounded-control bg-surface border border-border-crisp hover:border-electric-cyan text-on-surface text-xs sm:text-sm font-semibold transition">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">content_copy</span>
                        <span class="copy-label">Salin Nominal</span>
                    </button>
                </div>

                <!-- Tab Dual Payment -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" role="tablist" aria-label="Metode Pembayaran">
                    <button type="button"
                            id="tabMidtrans"
                            role="tab"
                            aria-selected="true"
                            aria-controls="panelMidtrans"
                            class="flex items-center justify-center gap-2 px-4 py-3.5 rounded-control border-2 border-electric-cyan bg-electric-cyan-soft text-on-electric-cyan-soft text-xs sm:text-sm font-semibold transition text-center">
                        <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">bolt</span>
                        <span>Payment Gateway Otomatis (Midtrans Snap)</span>
                    </button>
                    <button type="button"
                            id="tabManual"
                            role="tab"
                            aria-selected="false"
                            aria-controls="panelManual"
                            class="flex items-center justify-center gap-2 px-4 py-3.5 rounded-control border border-border-crisp bg-canvas text-on-surface-muted hover:border-electric-cyan text-xs sm:text-sm font-semibold transition text-center">
                        <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">account_balance</span>
                        <span>Transfer Bank Manual &amp; Unggah Bukti</span>
                    </button>
                </div>

                <!-- Alert Feedback JS Midtrans -->
                <div id="midtransFeedback" class="hidden rounded-control p-3.5 text-xs sm:text-sm border"></div>

                <!-- OPSI A: Midtrans Snap -->
                <div id="panelMidtrans" role="tabpanel" aria-labelledby="tabMidtrans" class="space-y-4">
                    <div class="rounded-control bg-canvas border border-border-crisp p-4 sm:p-5 space-y-3.5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="font-headline font-bold text-sm sm:text-base text-on-surface">Pembayaran Instan &amp; Verifikasi Otomatis</span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-verified-soft text-on-emerald-verified-soft text-xs font-semibold">
                                <span class="w-2 h-2 rounded-full bg-emerald-verified" aria-hidden="true"></span>
                                <span>Verifikasi Otomatis Instan</span>
                            </span>
                        </div>

                        <p class="text-xs sm:text-sm text-on-surface-muted leading-relaxed">
                            Selesaikan pembayaran langsung melalui popup Midtrans Snap Sandbox tanpa perlu mengunggah bukti transfer. Status pesanan diperbarui otomatis setelah diverifikasi oleh server Midtrans.
                        </p>

                        <div class="flex flex-wrap gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface border border-border-crisp text-xs font-semibold text-on-surface">
                                <span class="material-symbols-outlined text-[16px] text-electric-cyan-hover" aria-hidden="true">qr_code_2</span>
                                <span>QRIS</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface border border-border-crisp text-xs font-semibold text-on-surface">
                                <span class="material-symbols-outlined text-[16px] text-electric-cyan-hover" aria-hidden="true">account_balance</span>
                                <span>VA BCA / Mandiri / BNI / BRI</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface border border-border-crisp text-xs font-semibold text-on-surface">
                                <span class="material-symbols-outlined text-[16px] text-electric-cyan-hover" aria-hidden="true">account_balance_wallet</span>
                                <span>E-Wallet (GoPay / ShopeePay / OVO)</span>
                            </span>
                        </div>
                    </div>

                    @if($midtransConfigured)
                        <div class="space-y-2.5">
                            <button type="button"
                                    id="btnPayMidtrans"
                                    class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-control bg-electric-cyan hover:bg-electric-cyan-hover disabled:bg-slate-400 disabled:cursor-wait text-white font-semibold text-sm sm:text-base shadow-sm transition">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">payments</span>
                                <span id="btnPayMidtransLabel">Bayar Sekarang via Midtrans</span>
                            </button>

                            @if($payment && $payment->midtrans_order_id)
                                <button type="button"
                                        id="btnCheckMidtransStatus"
                                        class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-control border border-border-crisp bg-canvas hover:border-electric-cyan text-on-surface-muted hover:text-on-surface text-xs font-semibold transition">
                                    <span class="material-symbols-outlined text-[17px]" aria-hidden="true">sync</span>
                                    <span>Cek Status Transaksi Midtrans ({{ $payment->midtrans_order_id }})</span>
                                </button>
                            @endif
                        </div>
                    @else
                        <div class="rounded-control bg-vibrant-orange-soft border border-vibrant-orange/30 p-4 text-xs text-on-vibrant-orange-soft">
                            Layanan Midtrans Snap belum dikonfigurasi pada server ini. Silakan gunakan tab <strong>Transfer Bank Manual &amp; Unggah Bukti</strong>.
                        </div>
                    @endif
                </div>

                <!-- OPSI B: Transfer Bank Manual & Unggah Bukti -->
                <div id="panelManual" role="tabpanel" aria-labelledby="tabManual" class="hidden space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($bankAccounts as $account)
                            <div class="rounded-control border border-border-crisp bg-canvas p-4 flex flex-col justify-between gap-3">
                                <div>
                                    <span class="inline-block px-2.5 py-0.5 rounded-md bg-navy text-white text-xs font-semibold">
                                        {{ $account['bank'] }}
                                    </span>
                                    <p class="font-headline font-bold text-lg text-on-surface tabular-nums mt-2">
                                        {{ $account['number'] }}
                                    </p>
                                    <p class="text-xs text-on-surface-muted">a.n. {{ $account['holder'] }}</p>
                                </div>
                                <button type="button"
                                        data-copy="{{ $account['raw_number'] ?? preg_replace('/[^0-9]/', '', $account['number']) }}"
                                        class="w-full inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-control bg-surface border border-border-crisp hover:border-electric-cyan text-on-surface text-xs font-semibold transition">
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">content_copy</span>
                                    <span class="copy-label">Salin No. Rek</span>
                                </button>
                            </div>
                        @endforeach
                    </div>

                    <p class="px-3.5 py-2.5 rounded-control bg-vibrant-orange-soft text-on-vibrant-orange-soft text-xs leading-relaxed">
                        <strong>Catatan Demo:</strong> Nomor rekening di atas merupakan simulasi pembayaran untuk keperluan pengujian sistem.
                    </p>

                    @if($payment && $payment->proof_image)
                        <div class="rounded-control bg-emerald-verified-soft/70 border border-emerald-verified/30 p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-on-emerald-verified-soft">
                            <span class="font-semibold">Bukti transfer sudah pernah diunggah dan sedang menunggu verifikasi admin.</span>
                            <a href="{{ \Illuminate\Support\Facades\Storage::url($payment->proof_image) }}" target="_blank" rel="noopener noreferrer"
                               class="font-bold underline shrink-0">
                                Lihat File Bukti ↗
                            </a>
                        </div>
                    @endif

                    <form action="{{ route('booking.checkout.manual', $booking->booking_code) }}"
                          method="POST"
                          enctype="multipart/form-data"
                          class="space-y-4">
                        @csrf
                        <input type="hidden" name="payment_tab" value="manual">

                        <label class="cursor-pointer rounded-card border-2 border-dashed border-border-seat hover:border-electric-cyan bg-canvas p-6 sm:p-7 flex flex-col items-center justify-center text-center gap-2.5 transition">
                            <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-electric-cyan-soft text-on-electric-cyan-soft">
                                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">cloud_upload</span>
                            </span>
                            <div>
                                <span id="uploadFilename" class="block font-headline font-bold text-sm sm:text-base text-on-surface">
                                    Unggah Bukti Transfer
                                </span>
                                <span class="block text-xs text-on-surface-muted mt-1">
                                    Klik untuk memilih file JPG, JPEG, PNG, atau PDF (maks. 2 MB)
                                </span>
                            </div>
                            <input id="proofImageInput"
                                   name="proof_image"
                                   type="file"
                                   accept=".jpg,.jpeg,.png,.pdf"
                                   required
                                   class="sr-only">
                        </label>

                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-control bg-electric-cyan hover:bg-electric-cyan-hover text-white font-semibold text-sm sm:text-base shadow-sm transition">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span>
                            <span>Kirim Bukti Pembayaran</span>
                        </button>
                    </form>
                </div>

                <!-- Bantuan WhatsApp Admin -->
                <div class="pt-4 border-t border-border-crisp flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <span class="text-xs sm:text-sm text-on-surface-muted">Butuh bantuan atau konfirmasi cepat?</span>
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-control bg-emerald-verified hover:opacity-90 text-navy font-bold text-xs sm:text-sm shadow-sm transition">
                        <span class="material-symbols-outlined text-[19px]" aria-hidden="true">chat</span>
                        <span class="tabular-nums">Bantuan WhatsApp ({{ $waDisplay }})</span>
                    </a>
                </div>
            </section>
        @else
            <!-- Pesanan Dibatalkan / Ditolak -->
            <section class="bg-surface rounded-card border border-rose-200 shadow-card p-6 text-center space-y-3">
                <p class="text-sm text-rose-700 font-semibold">Pesanan ini sudah {{ $bookingStatus === 'rejected' ? 'ditolak' : 'dibatalkan' }} sehingga tidak dapat menerima pembayaran baru.</p>
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-control bg-navy text-white text-xs font-semibold">
                    Kembali ke Beranda
                </a>
            </section>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const root = document.getElementById('checkoutRoot');
            if (!root) return;

            const tokenUrl = root.dataset.tokenUrl;
            const verifyUrl = root.dataset.verifyUrl;
            const csrfToken = root.dataset.csrf;
            const defaultTab = root.dataset.defaultTab || 'midtrans';

            // === 1. TAB SWITCHER DUAL PAYMENT ===
            const tabMidtrans = document.getElementById('tabMidtrans');
            const tabManual = document.getElementById('tabManual');
            const panelMidtrans = document.getElementById('panelMidtrans');
            const panelManual = document.getElementById('panelManual');

            const activeCls = 'flex items-center justify-center gap-2 px-4 py-3.5 rounded-control border-2 border-electric-cyan bg-electric-cyan-soft text-on-electric-cyan-soft text-xs sm:text-sm font-semibold transition text-center';
            const inactiveCls = 'flex items-center justify-center gap-2 px-4 py-3.5 rounded-control border border-border-crisp bg-canvas text-on-surface-muted hover:border-electric-cyan text-xs sm:text-sm font-semibold transition text-center';

            function switchTab(mode) {
                if (!tabMidtrans || !tabManual || !panelMidtrans || !panelManual) return;
                if (mode === 'manual') {
                    tabManual.className = activeCls;
                    tabManual.setAttribute('aria-selected', 'true');
                    tabMidtrans.className = inactiveCls;
                    tabMidtrans.setAttribute('aria-selected', 'false');
                    panelManual.classList.remove('hidden');
                    panelMidtrans.classList.add('hidden');
                } else {
                    tabMidtrans.className = activeCls;
                    tabMidtrans.setAttribute('aria-selected', 'true');
                    tabManual.className = inactiveCls;
                    tabManual.setAttribute('aria-selected', 'false');
                    panelMidtrans.classList.remove('hidden');
                    panelManual.classList.add('hidden');
                }
            }

            if (tabMidtrans && tabManual) {
                tabMidtrans.addEventListener('click', () => switchTab('midtrans'));
                tabManual.addEventListener('click', () => switchTab('manual'));
                switchTab(defaultTab);
            }

            // === 2. COPY BUTTONS ===
            document.querySelectorAll('[data-copy]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const value = btn.dataset.copy;
                    if (navigator.clipboard && value) {
                        navigator.clipboard.writeText(value).catch(() => {});
                    }
                    const label = btn.querySelector('.copy-label');
                    if (label) {
                        const original = label.textContent;
                        label.textContent = 'Tersalin!';
                        setTimeout(() => { label.textContent = original; }, 1500);
                    }
                });
            });

            // === 3. FILE UPLOAD PREVIEW ===
            const fileInput = document.getElementById('proofImageInput');
            const fileLabel = document.getElementById('uploadFilename');
            if (fileInput && fileLabel) {
                fileInput.addEventListener('change', () => {
                    if (fileInput.files && fileInput.files[0]) {
                        fileLabel.textContent = 'File dipilih: ' + fileInput.files[0].name;
                    }
                });
            }

            // === 4. MIDTRANS SNAP + VERIFIKASI SERVER-SIDE ===
            const feedback = document.getElementById('midtransFeedback');
            const btnPay = document.getElementById('btnPayMidtrans');
            const btnPayLabel = document.getElementById('btnPayMidtransLabel');
            const btnCheckStatus = document.getElementById('btnCheckMidtransStatus');

            function showFeedback(message, type) {
                if (!feedback) return;
                feedback.classList.remove('hidden', 'bg-emerald-verified-soft', 'border-emerald-verified/30', 'text-on-emerald-verified-soft', 'bg-vibrant-orange-soft', 'border-vibrant-orange/30', 'text-on-vibrant-orange-soft', 'bg-rose-50', 'border-rose-200', 'text-rose-800');
                if (type === 'success') {
                    feedback.classList.add('bg-emerald-verified-soft', 'border-emerald-verified/30', 'text-on-emerald-verified-soft');
                } else if (type === 'warning') {
                    feedback.classList.add('bg-vibrant-orange-soft', 'border-vibrant-orange/30', 'text-on-vibrant-orange-soft');
                } else {
                    feedback.classList.add('bg-rose-50', 'border-rose-200', 'text-rose-800');
                }
                feedback.textContent = message;
            }

            async function verifyOnServer() {
                showFeedback('Memverifikasi status pembayaran langsung ke server Midtrans...', 'warning');
                try {
                    const res = await fetch(verifyUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        }
                    });
                    const data = await res.json();

                    if (!res.ok || !data.success) {
                        showFeedback(data.message || 'Gagal memverifikasi status pembayaran.', 'error');
                        return;
                    }

                    if (data.payment_status === 'paid' || data.payment_status === 'verified') {
                        showFeedback('Pembayaran berhasil diverifikasi LUNAS! Memuat ulang halaman...', 'success');
                        setTimeout(() => window.location.reload(), 900);
                    } else if (data.payment_status === 'waiting_verification') {
                        showFeedback('Pembayaran diterima dan sedang ditinjau verifikasi. Memuat ulang halaman...', 'warning');
                        setTimeout(() => window.location.reload(), 1200);
                    } else if (data.payment_status === 'pending') {
                        showFeedback('Transaksi masih menunggu penyelesaian pembayaran di Midtrans.', 'warning');
                    } else {
                        showFeedback('Status transaksi saat ini: ' + data.payment_status + '. Silakan coba bayar kembali atau gunakan Transfer Manual.', 'error');
                    }
                } catch (e) {
                    showFeedback('Terjadi gangguan jaringan saat memverifikasi status pembayaran.', 'error');
                }
            }

            if (btnCheckStatus) {
                btnCheckStatus.addEventListener('click', verifyOnServer);
            }

            if (btnPay) {
                btnPay.addEventListener('click', async () => {
                    btnPay.disabled = true;
                    if (btnPayLabel) btnPayLabel.textContent = 'Menyiapkan pembayaran...';

                    try {
                        const res = await fetch(tokenUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: JSON.stringify({})
                        });
                        const data = await res.json();

                        if (!res.ok || !data.success || !data.snap_token) {
                            showFeedback(data.message || 'Gagal membuat sesi pembayaran Midtrans.', 'error');
                            return;
                        }

                        if (typeof window.snap === 'undefined') {
                            showFeedback('Script Midtrans Snap belum termuat. Periksa koneksi internet Anda lalu muat ulang halaman.', 'error');
                            return;
                        }

                        window.snap.pay(data.snap_token, {
                            onSuccess: function () {
                                verifyOnServer();
                            },
                            onPending: function () {
                                verifyOnServer();
                            },
                            onError: function () {
                                showFeedback('Pembayaran gagal diproses oleh Midtrans. Silakan coba lagi atau pilih Transfer Manual.', 'error');
                            },
                            onClose: function () {
                                showFeedback('Jendela pembayaran ditutup. Anda dapat menekan tombol Bayar lagi atau memeriksa status transaksi.', 'warning');
                            }
                        });
                    } catch (e) {
                        showFeedback('Tidak dapat terhubung ke server untuk memulai pembayaran Midtrans.', 'error');
                    } finally {
                        btnPay.disabled = false;
                        if (btnPayLabel) btnPayLabel.textContent = 'Bayar Sekarang via Midtrans';
                    }
                });
            }
        });
    </script>
@endpush
