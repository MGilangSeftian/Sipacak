<?php

namespace App\Support;

/** Angka -> kata bahasa Indonesia (huruf kecil), untuk tanggal/tahun pada BAST. */
class TerbilangAngka
{
    private const ANGKA = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];

    public static function kata(int $n): string
    {
        if ($n === 0) return 'nol';
        return trim(preg_replace('/\s+/', ' ', self::bilang($n)));
    }

    private static function bilang(int $n): string
    {
        if ($n < 12) return self::ANGKA[$n];
        if ($n < 20) return self::bilang($n - 10) . ' belas';
        if ($n < 100) return self::bilang(intdiv($n, 10)) . ' puluh ' . self::bilang($n % 10);
        if ($n < 200) return 'seratus ' . self::bilang($n - 100);
        if ($n < 1000) return self::bilang(intdiv($n, 100)) . ' ratus ' . self::bilang($n % 100);
        if ($n < 2000) return 'seribu ' . self::bilang($n - 1000);
        if ($n < 1000000) return self::bilang(intdiv($n, 1000)) . ' ribu ' . self::bilang($n % 1000);
        return self::bilang(intdiv($n, 1000000)) . ' juta ' . self::bilang($n % 1000000);
    }
}