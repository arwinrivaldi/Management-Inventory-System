<?php

namespace App\Support;

/**
 * Format jumlah stok / qty sesuai satuan (UOM).
 *
 * - Satuan timbangan / takaran (KG, TON, LITER, M3, METER, ...) tampil 3 desimal: 15,000 KG
 * - Satuan hitungan (PCS, UNIT, BATANG, SAK, BOX, ...) tampil bulat: 15 PCS
 *
 * Format angka Indonesia: titik = ribuan, koma = desimal (1.250,500).
 */
class Qty
{
    /** Satuan yang diukur dengan timbangan / takaran, boleh pecahan. */
    public const SATUAN_DESIMAL = [
        'KG', 'KILOGRAM', 'GR', 'GRAM', 'ONS', 'TON',
        'LITER', 'LTR', 'L', 'ML',
        'M3', 'M2', 'M', 'METER', 'CM', 'MM',
    ];

    public static function desimal(?string $satuan): bool
    {
        return in_array(strtoupper(trim((string) $satuan)), self::SATUAN_DESIMAL, true);
    }

    /**
     * @param  mixed  $nilai
     * @param  string|null  $satuan  null = satuan tidak diketahui (tampil tanpa nol di belakang)
     */
    public static function format($nilai, ?string $satuan = null, string $kosong = '-'): string
    {
        if ($nilai === null || $nilai === '') {
            return $kosong;
        }

        $v = (float) $nilai;

        if ($satuan !== null && trim($satuan) !== '' && self::desimal($satuan)) {
            return number_format($v, 3, ',', '.');
        }

        // Satuan hitungan: bulat. Jika data lama ternyata pecahan, tetap tampilkan pecahannya.
        if ($satuan !== null && trim($satuan) !== '' && abs($v - round($v)) < 0.0005) {
            return number_format(round($v), 0, ',', '.');
        }

        return rtrim(rtrim(number_format($v, 3, ',', '.'), '0'), ',');
    }

    /** Atribut step untuk input angka: 1 untuk satuan hitungan, 0.001 untuk timbangan. */
    public static function step(?string $satuan): string
    {
        return self::desimal($satuan) ? '0.001' : '1';
    }
}
