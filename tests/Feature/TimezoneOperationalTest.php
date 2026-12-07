<?php

namespace Tests\Feature;

use App\Support\LocalTime;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TimezoneOperationalTest extends TestCase
{
    /**
     * Batas hari WIB harus tepat: 00:00:00 sampai 23:59:59 WIB,
     * dikonversi ke UTC untuk kolom TIMESTAMP.
     */
    public function test_day_bounds_convert_wib_midnight_to_utc(): void
    {
        [$from, $to] = LocalTime::dayBounds('2026-12-07');

        $this->assertSame('2026-12-06 17:00:00', $from->utc()->toDateTimeString());
        $this->assertSame('2026-12-07 16:59:59', $to->utc()->toDateTimeString());
    }

    /** Jam-jam rawan di sekitar pergantian hari WIB. */
    public static function wibHours(): array
    {
        return [
            '23:59 WIB' => ['2026-12-07 23:59:00'],
            '00:00 WIB' => ['2026-12-07 00:00:00'],
            '03:00 WIB' => ['2026-12-07 03:00:00'],
            '06:59 WIB' => ['2026-12-07 06:59:00'],
            '07:00 WIB' => ['2026-12-07 07:00:00'],
        ];
    }

    #[DataProvider('wibHours')]
    public function test_each_wib_hour_falls_inside_the_same_operational_day(string $wib): void
    {
        $moment = Carbon::parse($wib, LocalTime::TZ);
        [$from, $to] = LocalTime::dayBounds('2026-12-07');

        $this->assertTrue(
            $moment->utc()->between($from, $to),
            "{$wib} harus masuk hari operasional 7 Desember"
        );

        // Dan tanggal WIB hasil konversi balik harus tetap 7 Desember.
        $this->assertSame('2026-12-07', $moment->copy()->setTimezone(LocalTime::TZ)->toDateString());
    }

    /** Data sesaat sebelum tengah malam WIB bukan milik hari berikutnya. */
    public function test_moment_just_before_wib_midnight_belongs_to_previous_day(): void
    {
        $moment = Carbon::parse('2026-12-06 23:59:59', LocalTime::TZ);
        [$from, $to] = LocalTime::dayBounds('2026-12-07');

        $this->assertFalse($moment->utc()->between($from, $to));
        $this->assertSame('2026-12-06', LocalTime::toDate($moment->utc()));
    }

    /** Pergantian bulan: 1 Desember 00:00 WIB masih 30 November di UTC. */
    public function test_month_boundary_uses_wib_not_utc(): void
    {
        [$from, $to] = LocalTime::periodBounds('2026-12-01', '2026-12-31');

        $this->assertSame('2026-11-30 17:00:00', $from->utc()->toDateTimeString());
        $this->assertSame('2026-12-31 16:59:59', $to->utc()->toDateTimeString());

        // 30 Nov 23:00 WIB = 30 Nov 16:00 UTC -> di luar Desember
        $novLast = Carbon::parse('2026-11-30 23:00:00', LocalTime::TZ)->utc();
        $this->assertFalse($novLast->between($from, $to));

        // 1 Des 00:30 WIB = 30 Nov 17:30 UTC -> masuk Desember
        $decFirst = Carbon::parse('2026-12-01 00:30:00', LocalTime::TZ)->utc();
        $this->assertTrue($decFirst->between($from, $to));
    }

    /** Pergantian tahun: 1 Januari 00:00 WIB masih 31 Desember di UTC. */
    public function test_year_boundary_uses_wib_not_utc(): void
    {
        [$from, $to] = LocalTime::periodBounds('2027-01-01', '2027-01-31');
        $this->assertSame('2026-12-31 17:00:00', $from->utc()->toDateTimeString());

        $newYearWib = Carbon::parse('2027-01-01 00:10:00', LocalTime::TZ)->utc();
        $this->assertTrue($newYearWib->between($from, $to));
        $this->assertSame('2027-01-01', LocalTime::toDate($newYearWib));
    }

    /** `lastDays` menghasilkan 7 tanggal berurutan berakhir hari ini (WIB). */
    public function test_last_days_ends_today_in_wib(): void
    {
        $dates = LocalTime::lastDays(7);

        $this->assertCount(7, $dates);
        $this->assertSame(LocalTime::today(), end($dates));
        $this->assertSame(
            Carbon::parse($dates[0], LocalTime::TZ)->addDays(6)->toDateString(),
            $dates[6]
        );
    }

    /** Shift yang melewati tengah malam tetap satu shift dan tidak bocor harinya. */
    public function test_shift_crossing_midnight_stays_one_shift(): void
    {
        $opened = Carbon::parse('2026-12-06 22:00:00', LocalTime::TZ);
        $closed = Carbon::parse('2026-12-07 02:00:00', LocalTime::TZ);

        $this->assertSame('2026-12-06', LocalTime::toDate($opened->utc()));
        $this->assertSame('2026-12-07', LocalTime::toDate($closed->utc()));

        // Pembayaran 01:00 WIB tgl 7 masih di dalam periode shift.
        $payment = Carbon::parse('2026-12-07 01:00:00', LocalTime::TZ)->utc();
        $this->assertTrue($payment->between($opened->utc(), $closed->utc()));
    }

    /** Penyimpanan tetap UTC: nilai mentah tidak boleh bergeser 7 jam. */
    public function test_model_stores_utc_and_reads_wib_without_double_conversion(): void
    {
        $model = new \App\Models\CashShift();
        $original = Carbon::parse('2026-12-07 09:30:00', LocalTime::TZ);

        $model->opened_at = $original;

        // Nilai yang akan ditulis ke DB harus UTC (02:30), bukan WIB (09:30).
        // Eloquent men-serialize datetime menjadi string saat disimpan.
        $raw = (string) $model->getAttributes()['opened_at'];
        $this->assertSame('2026-12-07 02:30:00', $raw);

        // Dan saat dibaca kembali, tampil WIB dengan instan waktu yang sama.
        $this->assertSame($original->timestamp, $model->opened_at->timestamp);
        $this->assertSame('Asia/Jakarta', $model->opened_at->timezoneName);
    }
}
