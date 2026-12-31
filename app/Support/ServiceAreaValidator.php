<?php

namespace App\Support;

class ServiceAreaValidator
{
    /**
     * Bounding box koordinat Pulau Jawa (Banten s.d. Banyuwangi, termasuk Madura terdekat).
     */
    public const JAVA_LAT_MIN = -8.90;
    public const JAVA_LAT_MAX = -5.75;
    public const JAVA_LNG_MIN = 105.00;
    public const JAVA_LNG_MAX = 114.65;

    /**
     * Kata kunci wilayah luar Pulau Jawa yang tidak dilayani bus.
     */
    private const NON_JAVA_KEYWORDS = [
        'bali', 'denpasar', 'gilimanuk', 'kuta', 'ubud', 'singaraja', 'gianyar', 'tabanan', 'badung',
        'lombok', 'mataram', 'sumbawa', 'ntb', 'ntt', 'kupang', 'flores', 'labuan bajo',
        'sumatra', 'sumatera', 'lampung', 'bakauheni', 'palembang', 'jambi', 'bengkulu', 'padang',
        'pekanbaru', 'riau', 'medan', 'aceh', 'batam', 'bangka', 'belitung',
        'kalimantan', 'pontianak', 'banjarmasin', 'balikpapan', 'samarinda', 'palangkaraya', 'tarakan',
        'sulawesi', 'makassar', 'manado', 'palu', 'kendari', 'gorontalo',
        'maluku', 'ambon', 'ternate', 'papua', 'jayapura', 'sorong', 'timika', 'merauke',
    ];

    /**
     * Kata kunci area layanan antar-jemput sewa mobil (Kota Surabaya + perbatasan Waru / Purabaya / Juanda).
     */
    private const SURABAYA_KEYWORDS = [
        'surabaya', 'sby', 'waru', 'purabaya', 'bungurasih', 'juanda', 'sedati',
        'rungkut', 'wonokromo', 'gubeng', 'tegalsari', 'sukolilo', 'tandes',
        'dukuh pakis', 'wiyung', 'gayungan', 'jambangan', 'wonocolo', 'sawahan',
        'tambaksari', 'genteng', 'bubutan', 'simokerto', 'pabean', 'semampir',
        'krembangan', 'benowo', 'pakal', 'asemrowo', 'lakarsantri', 'sambikerep',
        'mulyorejo', 'gunung anyar', 'tenggilis', 'karang pilang', 'kenjeran',
        'bulak', 'ngagel', 'darmo', 'ketintang', 'jemursari', 'siwalankerto',
        'margorejo', 'citraland', 'pakuwon', 'kebraon', 'manukan', 'lidah',
        'tunjungan', 'basuki rahmat', 'hr muhammad', 'manyar', 'kertajaya',
        'dharmawangsa', 'diponegoro', 'ahmad yani', 'a. yani', 'kalianak',
        'perak', 'tanjung perak', 'sukomanunggal', 'dukuh kupang', 'aloha',
        'letjen sutoyo', 'krajan kulon', 'gedangan',
    ];

    public static function isTextInJavaCorridor(string $text): bool
    {
        $normalized = mb_strtolower($text);

        foreach (self::NON_JAVA_KEYWORDS as $keyword) {
            if (preg_match('/\b' . preg_quote($keyword, '/') . '\b/u', $normalized) === 1) {
                return false;
            }
        }

        return true;
    }

    public static function isCoordinateInJavaCorridor(?float $lat, ?float $lng): bool
    {
        if ($lat === null || $lng === null) {
            return true;
        }

        return $lat >= self::JAVA_LAT_MIN
            && $lat <= self::JAVA_LAT_MAX
            && $lng >= self::JAVA_LNG_MIN
            && $lng <= self::JAVA_LNG_MAX;
    }

    public static function isSurabayaPickupAddress(string $address): bool
    {
        $normalized = mb_strtolower($address);

        foreach (self::SURABAYA_KEYWORDS as $keyword) {
            if (str_contains($normalized, $keyword)) {
                return true;
            }
        }

        return false;
    }

    public static function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', $phone) ?? '';

        if (str_starts_with($digits, '62')) {
            return '0' . substr($digits, 2);
        }

        return $digits;
    }
}
