<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Illuminate\Support\Carbon;

/**
 * Satu-satunya pintu untuk waktu operasional.
 *
 * Penyimpanan tetap UTC (default Laravel + kolom TIMESTAMP MySQL).
 * Semua "hari operasional", periode laporan, dan tampilan memakai WIB.
 *
 * Aturan pemakaian:
 *  - Batas periode (WHERE ... BETWEEN / >= / <=) pada kolom TIMESTAMP:
 *      -> gunakan dayBounds() / periodBounds() yang mengembalikan UTC.
 *  - Kolom DATE murni (expense_date): bandingkan dengan tanggal WIB apa adanya.
 *  - Tampilan: format() mengembalikan string dalam WIB.
 */
final class LocalTime
{
    public const TZ = 'Asia/Jakarta';

    /** Waktu sekarang dalam zona operasional (WIB). */
    public static function now(): CarbonImmutable
    {
        return CarbonImmutable::now(self::TZ);
    }

    /** "Hari ini" menurut WIB, sebagai Y-m-d. */
    public static function today(): string
    {
        return self::now()->toDateString();
    }

    /**
     * Awal & akhir satu hari WIB sebagai UTC, siap dipakai query TIMESTAMP.
     * Contoh: 2026-12-07 WIB => ['2026-12-06 17:00:00', '2026-12-07 16:59:59'] UTC
     *
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}
     */
    public static function dayBounds(?string $date = null): array
    {
        $day = $date
            ? CarbonImmutable::parse($date, self::TZ)->startOfDay()
            : self::now()->startOfDay();

        return [
            $day->utc(),
            $day->endOfDay()->utc(),
        ];
    }

    /**
     * Batas rentang tanggal (inklusif) dalam WIB sebagai UTC.
     *
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}
     */
    public static function periodBounds(?string $start = null, ?string $end = null): array
    {
        $from = $start
            ? CarbonImmutable::parse($start, self::TZ)->startOfDay()
            : self::now()->startOfMonth();

        $to = $end
            ? CarbonImmutable::parse($end, self::TZ)->endOfDay()
            : self::now()->endOfDay();

        return [$from->utc(), $to->utc()];
    }

    /** Awal bulan berjalan dalam WIB sebagai tanggal. */
    public static function startOfMonth(): string
    {
        return self::now()->startOfMonth()->toDateString();
    }

    /**
     * N hari terakhir termasuk hari ini (WIB), sebagai daftar tanggal Y-m-d.
     *
     * @return list<string>
     */
    public static function lastDays(int $days): array
    {
        $out = [];
        $today = self::now()->startOfDay();

        for ($i = $days - 1; $i >= 0; $i--) {
            $out[] = $today->subDays($i)->toDateString();
        }

        return $out;
    }

    /** Ambil tanggal WIB (Y-m-d) dari sebuah timestamp UTC. */
    public static function toDate(?Carbon $value): ?string
    {
        return $value?->copy()->setTimezone(self::TZ)->toDateString();
    }

    /** Format tampilan WIB. Mengembalikan '-' bila kosong. */
    public static function format(?Carbon $value, string $format = 'd/m/Y H:i'): string
    {
        if (! $value) {
            return '-';
        }

        return $value->copy()->setTimezone(self::TZ)->translatedFormat($format);
    }

    /** Label zona untuk UI. */
    public static function label(): string
    {
        return 'WIB';
    }
}
