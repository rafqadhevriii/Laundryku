# Uji konkurensi penutupan shift dan rekonsiliasi

Jalankan terpisah dari PHPUnit. Harness ini memakai dua server HTTP lokal dan MySQL InnoDB dengan `performance_schema.data_lock_waits`; ia **tidak boleh diarahkan ke database operasional**.

## Prasyarat

- MySQL uji terisolasi sudah dimigrasikan, memakai database `laundryku_testing` dan datadir di dalam Hermes scratch. Secara default datadir `laundryku-concurrency-db`; untuk instance disposable lain, tetapkan `LAUNDRYKU_RACE_DATADIR` ke datadir tersebut. Server dan port hanya terikat ke loopback.
- Akun uji MySQL memiliki hak tulis hanya pada `laundryku_testing`; akun pemantau dapat membaca `performance_schema.data_lock_waits`, `data_locks`, dan `threads` pada instance **yang sama**. Skrip memeriksa nama database, port, dan datadir yang benar-benar terhubung sebelum membuat fixture.
- Simpan berkas JSON kredensial di Hermes scratch, **bukan di repo**: `{"user":"<akun-uji>","password":"<rahasia-uji>","root_password":"<rahasia-pemantau>","port":<port-uji>}`. Jangan commit atau tampilkan nilainya dalam laporan.
- PHP CLI, Python, dan aplikasi Laravel dengan dependensi tersedia. Port HTTP lokal bebas dipilih oleh harness.

Dari root proyek, jalankan:

```bash
LAUNDRYKU_RACE_CREDENTIALS='C:/Users/Acer/AppData/Local/hermes/cache/scratch/laundryku-concurrency-credentials.json' python tests/Concurrency/shift_close_assignment.py
```

Harness menahan row lock shift dan merekam ID koneksi pemegangnya. Router HTTP khusus pengujian merekam ID koneksi database dari masing-masing request setelah memverifikasi target fixture dan instance uji; pemantau `performance_schema` mengaitkan kedua waiter ke ID koneksi request, ID koneksi pemegang lock, dan primary key shift yang sama. Pemeriksaan tersebut dilakukan **sebelum** lock dilepas. Jika pengaitan lebih dulu, penutupan memasukkan pembayaran Rp24.000 dan dua audit tercatat. Jika penutupan lebih dulu, pengaitan ditolak, saldo final Rp100.000 dan hanya audit penutupan tercatat. Hasil HTTP dan database diverifikasi; fixture sintetis dihapus dan kedua proses `php -S` dihentikan pada akhir tes. Fixture direservasi secara eksklusif; file `state: creating` dan `state: ready` tanpa baris bisnis ter-commit dapat dibersihkan hanya setelah pemeriksaan marker sintetis dan instance uji. Ketika pembuktian waiter gagal, lock dilepas sebelum request HTTP ditunggu selesai dan sebelum cleanup. Gagal menghapus file fixture dilaporkan sebagai kegagalan; periksa fixture dan identitas DB sebelum mengulang cleanup.

Tes keselamatan terpisah: `python -B tests/Concurrency/test_harness_safety.py`; ulangi dengan `python -OB` untuk memastikan pemeriksaan tak hilang di mode optimasi. Tes DB memerlukan berkas kredensial uji pada lokasi default, atau `LAUNDRYKU_RACE_CREDENTIALS` serta `LAUNDRYKU_RACE_DATADIR` jika menggunakan instance scratch lain. Ia memaksa kegagalan tulis fixture dan memastikan transaksi di-rollback. Jangan menjalankan pada database operasional. Jika proses dihentikan paksa, periksa `laundryku-concurrency-fixture.json` dan `laundryku-concurrency-signals` di scratch sebelum mengulang — harness menolak menimpa fixture yang tertinggal.

Tes ini mencakup kedua urutan antrean pada row lock shift untuk satu skenario sintetis, bukan semua variasi konkurensi maupun uji Black Box manual/printer/QRIS.
