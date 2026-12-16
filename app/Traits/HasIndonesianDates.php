<?php

namespace App\Traits;

use DateTimeInterface;

/**
 * Trait pemformatan tanggal Indonesia dan nominal Rupiah untuk tampilan & surat izin.
 * Pertemuan 10: Trait.
 */
trait HasIndonesianDates
{
    public static function formatTanggalIndonesia(DateTimeInterface|string $date, bool $withTime = false): string
    {
        $bulanIndonesia = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $dt = $date instanceof DateTimeInterface ? $date : new \DateTimeImmutable($date);
        $day = $dt->format('d');
        $month = $bulanIndonesia[(int) $dt->format('n')] ?? $dt->format('m');
        $year = $dt->format('Y');

        $formatted = "{$day} {$month} {$year}";

        return $withTime ? $formatted . ' pukul ' . $dt->format('H:i') . ' WIB' : $formatted;
    }

    public static function formatRupiah(float|int $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}
