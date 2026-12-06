<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * Mengubah baris audit teknis menjadi kalimat yang bisa dibaca staf non-teknis.
 * Kunci aksi diambil dari nilai `action` yang benar-benar ditulis controller.
 */
class ActivityDescription
{
    private const LABELS = [
        'order.created' => ['Membuat pesanan', 'Pesanan', 'order'],
        'order.status_changed' => ['Mengubah status pesanan', 'Pesanan', 'order'],
        'payment.recorded' => ['Mencatat pembayaran', 'Pembayaran', 'payment'],
        'payment.retried' => ['Mengajukan ulang pembayaran', 'Pembayaran', 'payment'],
        'payment.confirmed' => ['Mengonfirmasi pembayaran lunas', 'Pembayaran', 'payment'],
        'payment.rejected' => ['Menolak pembayaran', 'Pembayaran', 'payment'],
        'payment.reconciled' => ['Rekonsiliasi pembayaran', 'Pembayaran', 'payment'],
        'qris.updated' => ['Mengganti gambar QRIS usaha', 'QRIS usaha', 'qris'],
        'shift.opened' => ['Membuka shift kasir', 'Shift kasir', 'shift'],
        'shift.closed' => ['Menutup shift kasir', 'Shift kasir', 'shift'],
        'shift.reviewed' => ['Meninjau selisih kas', 'Shift kasir', 'shift'],
        'expense.created' => ['Mencatat pengeluaran', 'Pengeluaran', 'expense'],
        'inventory.item_created' => ['Menambah barang persediaan', 'Persediaan', 'inventory'],
        'inventory.movement_recorded' => ['Mencatat mutasi stok', 'Persediaan', 'inventory'],
        'inventory.adjustment_requested' => ['Mengajukan koreksi stok', 'Persediaan', 'inventory'],
        'inventory.adjustment_approved' => ['Menyetujui koreksi stok', 'Persediaan', 'inventory'],
        'inventory.adjustment_rejected' => ['Menolak koreksi stok', 'Persediaan', 'inventory'],
        'blackbox.fixtures_prepared' => ['Menyiapkan data uji', 'Data uji', 'system'],
        'blackbox.advanced_prepared' => ['Menyiapkan data uji lanjutan', 'Data uji', 'system'],
    ];

    private const SUBJECTS = [
        'order' => 'Pesanan',
        'payment' => 'Pembayaran',
        'cash_shift' => 'Shift kasir',
        'expense' => 'Pengeluaran',
        'inventory_item' => 'Barang persediaan',
        'inventory_movement' => 'Mutasi stok',
        'business_setting' => 'Pengaturan usaha',
        'business' => 'Usaha',
    ];

    private const STATUSES = [
        'received' => 'diterima',
        'processing' => 'diproses',
        'ready' => 'siap diambil',
        'picked_up' => 'sudah diambil',
        'cancelled' => 'dibatalkan',
        'pending' => 'menunggu konfirmasi',
        'paid' => 'lunas',
        'rejected' => 'ditolak',
        'approved' => 'disetujui',
        'open' => 'masih berjalan',
        'closed' => 'sudah ditutup',
    ];

    private const METHODS = [
        'cash' => 'tunai',
        'transfer' => 'transfer',
        'qris' => 'QRIS',
    ];

    public static function title(string $action): string
    {
        return self::LABELS[$action][0] ?? 'Aktivitas lain';
    }

    public static function subjectLabel(?string $type): string
    {
        return $type === null ? 'Data' : (self::SUBJECTS[$type] ?? 'Data lain');
    }

    /** Ringkasan singkat isi sebelum/sesudah untuk kolom "Keterangan". */
    public static function summary(?array $details): string
    {
        if (! $details) {
            return 'Tidak ada rincian tambahan.';
        }

        $parts = [];

        if (isset($details['number'])) {
            $parts[] = 'Nomor '.$details['number'];
        }
        if (isset($details['from'], $details['to'])) {
            $parts[] = 'Dari '.self::status($details['from']).' ke '.self::status($details['to']);
        }
        if (isset($details['method'])) {
            $parts[] = 'Metode '.self::method($details['method']);
        }
        if (isset($details['amount']) && is_numeric($details['amount'])) {
            $parts[] = 'Nominal '.self::money($details['amount']);
        }
        if (isset($details['type']) && isset($details['quantity'])) {
            $parts[] = self::movementType($details['type']).' '.self::number($details['quantity']);
        }
        if (isset($details['category'])) {
            $parts[] = 'Kategori '.$details['category'];
        }
        if (isset($details['name'])) {
            $parts[] = 'Nama '.$details['name'];
        }
        if (isset($details['opening_cash'])) {
            $parts[] = 'Modal awal '.self::money($details['opening_cash']);
        }
        if (array_key_exists('difference', $details) && is_numeric($details['difference'])) {
            $parts[] = 'Selisih '.self::money($details['difference']);
        }
        if (isset($details['verification_note'])) {
            $parts[] = 'Catatan dana masuk: '.self::text($details['verification_note']);
        }
        if (isset($details['reason'])) {
            $parts[] = 'Alasan: '.self::text($details['reason']);
        }

        return $parts ? implode(' · ', $parts) : 'Tidak ada rincian tambahan.';
    }

    /** Rincian berpasangan label → nilai untuk panel "Lihat detail". */
    public static function fields(?array $details, ?string $action = null): array
    {
        if (! $details) {
            return [];
        }

        $map = [
            'number' => 'Nomor pesanan',
            'from' => 'Status sebelumnya',
            'to' => 'Status sekarang',
            'method' => 'Metode pembayaran',
            'amount' => 'Nominal',
            'status' => 'Status',
            'reference' => 'Referensi transaksi',
            'notes' => 'Catatan',
            'reason' => 'Alasan penolakan',
            'verification_note' => 'Catatan pemeriksaan dana',
            'type' => 'Jenis mutasi',
            'quantity' => 'Jumlah',
            'category' => 'Kategori',
            'name' => 'Nama',
            'opening_cash' => 'Modal awal shift',
            'expected_cash' => 'Kas seharusnya',
            'closing_cash' => 'Kas saat ditutup',
            'difference' => 'Selisih kas',
            'requested_quantity' => 'Jumlah diajukan',
        ];
        // QRIS menyimpan path gambar; mutasi stok memakai kunci yang sama untuk angka stok.
        if ($action === 'qris.updated') {
            $map['before'] = 'Gambar sebelumnya';
            $map['after'] = 'Gambar sekarang';
        } elseif (str_starts_with((string) $action, 'inventory.')) {
            $map['before'] = 'Stok sebelumnya';
            $map['after'] = 'Stok sekarang';
        } else {
            $map['before'] = 'Sebelumnya';
            $map['after'] = 'Sekarang';
        }

        $rows = [];
        foreach ($details as $key => $value) {
            if (in_array($key, ['branch_id', 'order_id', 'attempt_id', 'cash_shift_id', 'item_id', 'confirmed_by', 'synthetic'], true)) {
                continue;
            }
            $rows[] = [self::fieldLabel($map, $key), self::fieldValue($key, $value, $map)];
        }

        return $rows;
    }

    private static function fieldLabel(array $map, string $key): string
    {
        return $map[$key] ?? ucfirst(str_replace('_', ' ', $key));
    }

    private static function fieldValue(string $key, mixed $value, array $map): string
    {
        if ($value === null || $value === '') {
            return 'Kosong';
        }
        if (is_bool($value)) {
            return $value ? 'Ya' : 'Tidak';
        }
        if (in_array($key, ['amount', 'opening_cash', 'expected_cash', 'closing_cash', 'difference'], true) && is_numeric($value)) {
            return self::money($value);
        }
        if (in_array($key, ['from', 'to', 'status'], true)) {
            return ucfirst(self::status((string) $value));
        }
        if ($key === 'method') {
            return ucfirst(self::method((string) $value));
        }
        if ($key === 'type') {
            return self::movementType((string) $value);
        }
        if (in_array($key, ['before', 'after'], true) && is_string($value) && str_contains($value, '/')) {
            return basename($value);
        }
        // Snapshot pembayaran lama menyimpan array; ubah ke kalimat pendek.
        if (in_array($key, ['before', 'after'], true) && is_array($value)) {
            $snapshot = [];
            if (isset($value['method'])) {
                $snapshot[] = 'Metode '.self::method((string) $value['method']);
            }
            if (isset($value['status'])) {
                $snapshot[] = 'status '.self::status((string) $value['status']);
            }
            if (isset($value['amount']) && is_numeric($value['amount'])) {
                $snapshot[] = self::money($value['amount']);
            }

            return $snapshot ? ucfirst(implode(', ', $snapshot)) : 'Tidak tercatat';
        }
        if (is_array($value)) {
            return json_encode($value, JSON_UNESCAPED_UNICODE) ?: '-';
        }

        return (string) $value;
    }

    private static function status(string $value): string
    {
        return self::STATUSES[$value] ?? $value;
    }

    private static function method(string $value): string
    {
        return self::METHODS[$value] ?? $value;
    }

    private static function movementType(string $value): string
    {
        return ['in' => 'Stok masuk', 'out' => 'Stok keluar', 'adjust' => 'Koreksi stok', 'adjustment' => 'Koreksi stok'][$value] ?? $value;
    }

    private static function text(string $value): string
    {
        $value = trim($value);

        return $value === '' ? '(tanpa catatan)' : (mb_strlen($value) > 120 ? mb_substr($value, 0, 117).'…' : $value);
    }

    private static function money(mixed $value): string
    {
        return 'Rp '.number_format((float) $value, 0, ',', '.');
    }

    private static function number(mixed $value): string
    {
        return is_numeric($value) ? rtrim(rtrim(number_format((float) $value, 2, ',', '.'), '0'), ',') : (string) $value;
    }

    public static function time(?Carbon $value, ?Carbon $now = null): string
    {
        if (! $value) {
            return 'Waktu tidak tercatat';
        }

        return $value->translatedFormat('d M Y, H:i');
    }
}
