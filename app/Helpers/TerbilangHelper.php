<?php

declare(strict_types=1);

namespace App\Helpers;

class TerbilangHelper
{
    /**
     * Convert numeric amount to formal Indonesian words with "Rupiah" suffix.
     */
    public static function make(float|int $number): string
    {
        $number = abs((int) floor($number));
        if ($number === 0) {
            return 'Nol Rupiah';
        }

        $words = self::spell($number);
        $cleanWords = preg_replace('/\s+/', ' ', trim($words));

        return ucwords((string) $cleanWords).' Rupiah';
    }

    private static function spell(int $number): string
    {
        $huruf = [
            '', 'satu', 'dua', 'tiga', 'empat', 'lima',
            'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas',
        ];

        if ($number < 12) {
            return $huruf[$number];
        }

        if ($number < 20) {
            return $huruf[$number - 10].' belas';
        }

        if ($number < 100) {
            $sisa = self::spell($number % 10);

            return self::spell((int) ($number / 10)).' puluh'.($sisa !== '' ? ' '.$sisa : '');
        }

        if ($number < 200) {
            $sisa = self::spell($number - 100);

            return 'seratus'.($sisa !== '' ? ' '.$sisa : '');
        }

        if ($number < 1000) {
            $sisa = self::spell($number % 100);

            return self::spell((int) ($number / 100)).' ratus'.($sisa !== '' ? ' '.$sisa : '');
        }

        if ($number < 2000) {
            $sisa = self::spell($number - 1000);

            return 'seribu'.($sisa !== '' ? ' '.$sisa : '');
        }

        if ($number < 1000000) {
            $sisa = self::spell($number % 1000);

            return self::spell((int) ($number / 1000)).' ribu'.($sisa !== '' ? ' '.$sisa : '');
        }

        if ($number < 1000000000) {
            $sisa = self::spell($number % 1000000);

            return self::spell((int) ($number / 1000000)).' juta'.($sisa !== '' ? ' '.$sisa : '');
        }

        if ($number < 1000000000000) {
            $sisa = self::spell($number % 1000000000);

            return self::spell((int) ($number / 1000000000)).' milyar'.($sisa !== '' ? ' '.$sisa : '');
        }

        $sisa = self::spell($number % 1000000000000);

        return self::spell((int) ($number / 1000000000000)).' triliun'.($sisa !== '' ? ' '.$sisa : '');
    }
}
