<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RecaptchaService
{
    public function isEnabled(): bool
    {
        return filled(config('services.recaptcha.site_key'))
            && filled(config('services.recaptcha.secret_key'));
    }

    public function siteKey(): ?string
    {
        $key = config('services.recaptcha.site_key');

        return filled($key) ? (string) $key : null;
    }

    /**
     * Ambil soal Math CAPTCHA aktif untuk scope form tertentu, atau buat baru jika belum ada.
     */
    public function getMathChallenge(string $scope = 'default'): array
    {
        $sessionKey = "math_captcha.{$scope}";
        $challenge = session($sessionKey);

        if (is_array($challenge) && isset($challenge['question'], $challenge['answer'])) {
            return $challenge;
        }

        return $this->generateMathChallenge($scope);
    }

    /**
     * Buat soal penjumlahan baru untuk fallback Math CAPTCHA berbasis session.
     */
    public function generateMathChallenge(string $scope = 'default'): array
    {
        $a = random_int(1, 12);
        $b = random_int(1, 12);

        $challenge = [
            'a' => $a,
            'b' => $b,
            'question' => "{$a} + {$b}",
            'answer' => $a + $b,
        ];

        session(["math_captcha.{$scope}" => $challenge]);

        return $challenge;
    }

    /**
     * Verifikasi Google reCAPTCHA v2 jika key tersedia, atau fallback Math CAPTCHA jika kosong.
     *
     * @return array{passed: bool, mode: string, message: ?string}
     */
    public function verify(Request $request, string $scope = 'default'): array
    {
        if ($this->isEnabled()) {
            $token = $request->input('g-recaptcha-response');

            if (blank($token)) {
                return [
                    'passed' => false,
                    'mode' => 'recaptcha',
                    'message' => 'Harap centang verifikasi keamanan reCAPTCHA terlebih dahulu.',
                ];
            }

            try {
                $response = Http::asForm()
                    ->timeout(8)
                    ->post('https://www.google.com/recaptcha/api/siteverify', [
                        'secret' => (string) config('services.recaptcha.secret_key'),
                        'response' => (string) $token,
                        'remoteip' => $request->ip(),
                    ]);

                if ($response->successful() && $response->json('success') === true) {
                    return [
                        'passed' => true,
                        'mode' => 'recaptcha',
                        'message' => null,
                    ];
                }

                return [
                    'passed' => false,
                    'mode' => 'recaptcha',
                    'message' => 'Verifikasi reCAPTCHA gagal atau kedaluwarsa. Silakan coba lagi.',
                ];
            } catch (\Throwable $e) {
                Log::warning('reCAPTCHA verification request failed', [
                    'scope' => $scope,
                    'error' => $e->getMessage(),
                ]);

                return [
                    'passed' => false,
                    'mode' => 'recaptcha',
                    'message' => 'Gagal menghubungi layanan verifikasi reCAPTCHA. Silakan coba beberapa saat lagi.',
                ];
            }
        }

        $sessionKey = "math_captcha.{$scope}";
        $challenge = session($sessionKey);
        $rawAnswer = trim((string) $request->input('captcha_answer', ''));

        // Selalu hapus challenge setelah dicek agar tidak dapat dipakai ulang (anti-replay)
        session()->forget($sessionKey);

        if (! is_array($challenge) || ! isset($challenge['answer'])) {
            return [
                'passed' => false,
                'mode' => 'math',
                'message' => 'Sesi verifikasi matematika telah berakhir. Silakan jawab soal baru.',
            ];
        }

        if ($rawAnswer === '' || ! ctype_digit($rawAnswer) || (int) $rawAnswer !== (int) $challenge['answer']) {
            return [
                'passed' => false,
                'mode' => 'math',
                'message' => 'Jawaban verifikasi matematika salah. Silakan hitung ulang soal baru.',
            ];
        }

        return [
            'passed' => true,
            'mode' => 'math',
            'message' => null,
        ];
    }
}
