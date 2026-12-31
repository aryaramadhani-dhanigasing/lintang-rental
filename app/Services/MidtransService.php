<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MidtransService
{
    public function isProduction(): bool
    {
        return (bool) config('services.midtrans.is_production', false);
    }

    public function serverKey(): ?string
    {
        $key = config('services.midtrans.server_key');

        return filled($key) ? (string) $key : null;
    }

    public function clientKey(): ?string
    {
        $key = config('services.midtrans.client_key');

        return filled($key) ? (string) $key : null;
    }

    public function isConfigured(): bool
    {
        return filled($this->serverKey()) && filled($this->clientKey());
    }

    public function snapBaseUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com'
            : 'https://app.sandbox.midtrans.com';
    }

    public function apiBaseUrl(): string
    {
        return $this->isProduction()
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';
    }

    public function snapJsUrl(): string
    {
        return $this->snapBaseUrl() . '/snap/snap.js';
    }

    /**
     * Buat atau ambil kembali Midtrans Snap Token untuk pembayaran booking.
     *
     * @return array{success: bool, snap_token?: string, order_id?: string, redirect_url?: ?string, message?: string}
     */
    public function createSnapToken(Booking $booking, Payment $payment, bool $forceNew = false): array
    {
        if (! $this->isConfigured()) {
            return [
                'success' => false,
                'message' => 'Pembayaran Midtrans belum dikonfigurasi pada server. Silakan gunakan Transfer Bank Manual.',
            ];
        }

        if (! $forceNew && filled($payment->midtrans_snap_token) && filled($payment->midtrans_order_id)) {
            return [
                'success' => true,
                'snap_token' => $payment->midtrans_snap_token,
                'order_id' => $payment->midtrans_order_id,
                'redirect_url' => null,
            ];
        }

        $grossAmount = (int) round((float) $booking->total_price);
        $orderId = $booking->booking_code . '-' . strtoupper(Str::random(4));

        $itemName = $booking->booking_type === 'bus_ticket'
            ? 'Tiket Bus ' . ($booking->busSchedule?->route?->origin ?? '') . ' - ' . ($booking->busSchedule?->route?->destination ?? '')
            : 'Sewa Mobil ' . ($booking->vehicle?->name ?? 'Armada') . " ({$booking->total_days} Hari)";

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'item_details' => [
                [
                    'id' => $booking->booking_code,
                    'price' => $grossAmount,
                    'quantity' => 1,
                    'name' => Str::limit(trim($itemName), 50, ''),
                ],
            ],
            'customer_details' => [
                'first_name' => Str::limit($booking->customer_name, 50, ''),
                'email' => $booking->customer_email ?: 'customer@lintang-rental.local',
                'phone' => $booking->customer_phone,
            ],
        ];

        try {
            $response = Http::withBasicAuth((string) $this->serverKey(), '')
                ->acceptJson()
                ->asJson()
                ->timeout(15)
                ->post($this->snapBaseUrl() . '/snap/v1/transactions', $payload);

            if (! $response->successful()) {
                Log::warning('Midtrans Snap token creation failed', [
                    'booking_code' => $booking->booking_code,
                    'status' => $response->status(),
                    'body' => $response->json(),
                ]);

                return [
                    'success' => false,
                    'message' => 'Gagal membuat sesi pembayaran Midtrans. Silakan coba lagi atau gunakan Transfer Manual.',
                ];
            }

            $token = $response->json('token');

            if (blank($token)) {
                return [
                    'success' => false,
                    'message' => 'Respons Midtrans tidak menyertakan Snap Token.',
                ];
            }

            $payment->update([
                'payment_method' => 'midtrans',
                'midtrans_order_id' => $orderId,
                'midtrans_snap_token' => $token,
                'payment_status' => in_array($payment->payment_status, ['paid', 'verified'], true)
                    ? $payment->payment_status
                    : 'pending',
            ]);

            return [
                'success' => true,
                'snap_token' => $token,
                'order_id' => $orderId,
                'redirect_url' => $response->json('redirect_url'),
            ];
        } catch (\Throwable $e) {
            Log::error('Midtrans Snap exception', [
                'booking_code' => $booking->booking_code,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'Tidak dapat terhubung ke gateway Midtrans saat ini.',
            ];
        }
    }

    /**
     * Verifikasi status transaksi secara server-side ke Core API Midtrans.
     *
     * @return array{success: bool, mapped_status?: string, transaction_status?: string, payment_type?: ?string, fraud_status?: ?string, gross_amount?: ?float, message?: string}
     */
    public function checkTransactionStatus(string $orderId): array
    {
        if (blank($this->serverKey())) {
            return [
                'success' => false,
                'message' => 'Server key Midtrans belum dikonfigurasi.',
            ];
        }

        try {
            $response = Http::withBasicAuth((string) $this->serverKey(), '')
                ->acceptJson()
                ->timeout(15)
                ->get($this->apiBaseUrl() . '/v2/' . rawurlencode($orderId) . '/status');

            if (! $response->successful()) {
                Log::warning('Midtrans status check failed', [
                    'order_id' => $orderId,
                    'status' => $response->status(),
                    'body' => $response->json(),
                ]);

                return [
                    'success' => false,
                    'message' => 'Gagal memverifikasi status transaksi ke Midtrans.',
                ];
            }

            $data = $response->json() ?? [];
            $transactionStatus = (string) ($data['transaction_status'] ?? '');
            $fraudStatus = isset($data['fraud_status']) ? (string) $data['fraud_status'] : null;
            $paymentType = isset($data['payment_type']) ? (string) $data['payment_type'] : null;
            $grossAmount = isset($data['gross_amount']) ? (float) $data['gross_amount'] : null;

            $mappedStatus = match (true) {
                $transactionStatus === 'settlement' => 'paid',
                $transactionStatus === 'capture' && ($fraudStatus === null || $fraudStatus === 'accept') => 'paid',
                $transactionStatus === 'capture' && $fraudStatus === 'challenge' => 'waiting_verification',
                $transactionStatus === 'pending' => 'pending',
                $transactionStatus === 'expire' => 'expired',
                in_array($transactionStatus, ['deny', 'cancel'], true) => 'rejected',
                default => 'pending',
            };

            return [
                'success' => true,
                'mapped_status' => $mappedStatus,
                'transaction_status' => $transactionStatus,
                'payment_type' => $paymentType,
                'fraud_status' => $fraudStatus,
                'gross_amount' => $grossAmount,
            ];
        } catch (\Throwable $e) {
            Log::error('Midtrans status check exception', [
                'order_id' => $orderId,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'Terjadi gangguan koneksi saat memverifikasi pembayaran Midtrans.',
            ];
        }
    }
}
