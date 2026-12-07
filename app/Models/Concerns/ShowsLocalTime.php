<?php

namespace App\Models\Concerns;

use App\Support\LocalTime;
use DateTimeInterface;
use Illuminate\Support\Carbon;

/**
 * Tampilkan waktu dalam zona operasional (WIB) tanpa mengubah penyimpanan.
 *
 * Penyimpanan tetap UTC. Trait ini HANYA menggeser zona saat atribut dibaca.
 *
 * Penting: JANGAN menimpa getAttribute(), karena Eloquent memakai jalur yang
 * sama saat menyimpan (getAttributesForInsert / getDirty) sehingga Carbon WIB
 * akan tertulis apa adanya ke kolom TIMESTAMP dan terjadi konversi ganda (+7).
 * Karena itu dipakai getAttributeValue() untuk baca, dan setAttribute()
 * menormalkan nilai tulis kembali ke UTC.
 */
trait ShowsLocalTime
{
    /** Setiap atribut datetime tampil dalam WIB. */
    public function getAttributeValue($key)
    {
        $value = parent::getAttributeValue($key);

        if ($value instanceof Carbon) {
            return $value->copy()->setTimezone(LocalTime::TZ);
        }

        return $value;
    }

    /**
     * Saat menulis, normalisasi Carbon ke UTC agar tidak terjadi konversi ganda.
     * Instan waktunya tidak berubah — hanya representasi zonanya.
     */
    public function setAttribute($key, $value)
    {
        if ($value instanceof DateTimeInterface) {
            $value = Carbon::instance($value)->utc();
        }

        return parent::setAttribute($key, $value);
    }
}
