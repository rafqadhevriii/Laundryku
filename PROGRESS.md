# Status proyek Laundryku

Diperbarui: 2026-12-07. Lingkungan Black Box manual terisolasi.

## Fitur yang sudah dikerjakan
- Login dan hak akses Pemilik/Kasir, pemisahan usaha dan cabang.
- Manajemen Kasir, layanan, pelanggan, pesanan, status, pembayaran manual.
- Shift kasir, pengeluaran, inventaris, koreksi stok dengan persetujuan.
- Dashboard: pesanan terlambat, siap diambil, stok menipis.
- Nota cetak, audit log.
- Laporan pendapatan PDF, CSV, Excel.
- Laporan operasional dan ekspor Excel.

## Pembayaran tunai dan shift
- Pembayaran tunai baru menyimpan `payments.cash_shift_id`; kasir wajib mempunyai shift aktif sendiri pada usaha/cabang pesanan.
- Shift beberapa kasir boleh tumpang tindih. Pemilik tetap dapat menerima tunai dengan memilih shift aktif di cabang pesanan; `recorded_by` tetap menyimpan aktor pencatat.
- Penutupan hanya menjumlah pembayaran tunai lunas milik ID shift tersebut. Pembayaran dan penutupan mengunci baris shift yang sama untuk mencegah pembayaran masuk setelah shift ditutup.
- Unique `order_id`, penguncian pesanan, alur pembayaran digital, konfirmasi Pemilik, dan audit log dipertahankan. ID shift dicatat pada audit pembayaran.
- Pembayaran historis tetap utuh dengan ID shift NULL, tanpa backfill berdasarkan tebakan waktu. Total shift yang sudah ditutup tidak dihitung ulang.
- Shift terbuka tetap diblokir jika masih ada pembayaran tunai historis belum ditinjau dalam periode/cabangnya. Keputusan eksplisit Pemilik “historis belum teralokasi” membuka blokir tanpa memasukkan uang itu ke kas shift.

## Rekonsiliasi historis dan pengajuan ulang digital
- Halaman Pemilik: `/owner/payment-reconciliation`, dengan filter cabang, tanggal bayar, nomor pesanan, dan status peninjauan; daftar hanya memuat tunai lunas tanpa shift dari usaha Pemilik.
- Pengaitan memerlukan pilihan shift dan alasan/bukti. Hanya shift **open**, usaha/cabang sama, dan waktu pembayaran antara pembukaan shift dan waktu sekarang yang diterima. Tidak ada pilihan atau atribusi otomatis. Shift submitted/reviewed tidak diubah atau dihitung ulang.
- Pembayaran ambigu dapat ditandai `unallocated` dengan alasan wajib. Nominal, metode, status lunas, dan pendapatan tidak berubah. Pengecualian terlihat pada ringkasan dan laporan keputusan; tidak masuk kas shift. Bukti baru dapat mengubah pengecualian menjadi pengaitan valid selama shift masih terbuka.
- Pengaitan hanya sekali; tidak tersedia pindah/hapus kaitan. Transaksi dan lock shift/payment menyelaraskan keputusan dengan penutupan. Setiap keputusan menyimpan aktor, waktu, alasan, status sebelum/sesudah, dan tujuan dalam audit log. Keputusan terdahulu tidak ditimpa di audit.
- Kasir dapat mengajukan ulang rejected dalam usaha/cabangnya; Pemilik untuk seluruh cabang usahanya. Sesuai spesifikasi, pengajuan ulang hanya transfer/QRIS (termasuk melalui endpoint pencatatan lama), selalu pending, dan jumlah berasal dari total pesanan. Penggantian rejected menjadi tunai tidak lagi diizinkan. Pending/paid dan pengajuan ulang tanpa pembayaran ditolak tidak diterima.
- Tabel `payment_attempts` menyimpan nomor percobaan, pencatat/peninjau, referensi, catatan awal, alasan penolakan terpisah, jumlah, status, dan waktu. Konfirmasi/penolakan hanya memperbarui percobaan pending saat ini; percobaan sebelumnya dipertahankan. Pembayaran tetap satu baris per pesanan sehingga laporan pendapatan tidak mengganda.
- Pembayaran lama tanpa percobaan disalin sebagai snapshot saat ditindaklanjuti, bukan saat migrasi. Snapshot memakai data/waktu yang masih tersedia; riwayat lebih lama yang sudah tertimpa oleh versi lama tidak direkonstruksi. Audit log lama tetap utuh.
- Detail pesanan menampilkan alasan penolakan, formulir pengajuan ulang, status terkini, dan riwayat percobaan. Operasi pembayaran menolak akun/usaha/cabang Kasir yang tidak aktif.

## UI/UX Tahap A
- Branch `feat/uiux-stage-a` dari main a04ef7d: identitas orisinal pakaian/gelembung, logo SVG terang/gelap, simbol dan favicon lokal.
- Design tokens navy/teal/putih, font sistem lokal, hirarki teks, fokus dan kontrol konsisten. Teal gelap dipakai untuk teks/tombol agar kontras memadai.
- Layout menggunakan komponen Blade untuk head, brand, ikon, tombol, alert, field, sidebar/menu dan topbar. Menu dikelompokkan sesuai peran dan tetap memakai route lama; indikator aktif memiliki bentuk/teks/aria-current selain warna.
- Sidebar mobile berbasis dialog: Enter/Tab, fokus terkurung, Escape/backdrop/tombol tutup, pengembalian fokus, dan fallback details tanpa JS. Identitas usaha/cabang/peran serta logout dipertahankan.
- Login/setup selaras identitas visual: label dan pesan error terasosiasi, old input nonrahasia, petunjuk kontekstual, toggle password, dan feedback submit. Validasi server tidak diubah.
- CSS/JS lokal dibundel Vite, transisi 160ms menghormati prefers-reduced-motion; tabel lama diberi area geser berlabel saat meluber. Grup aksi filter membungkus agar tidak meluber.
- Tidak mengubah controller, route, middleware, model, kalkulasi, migration, seeder, atau CSS nota standalone. Tahap B/C untuk konten/modul lebih lanjut belum dikerjakan.

## UI/UX Tahap B
- Branch `feat/uiux-stage-b` dari main cca5d66. Dashboard memakai KPI, konteks periode/cabang dan CTA dari data controller, tanpa angka/tren/grafik buatan.
- Daftar pesanan mempertahankan GET search/status/query pagination, badge teks pengerjaan/pembayaran, tabel desktop, kartu mobile, pencarian kosong dan tautan detail.
- Form baru mengelompokkan pelanggan/cabang, layanan dan catatan. Old input/error terasosiasi dipertahankan, baris dinamis berindeks unik sampai 20, kg/barang mengikuti aturan yang ada. Ringkasan hanya menampilkan tarif/jumlah/durasi; total uang dan estimasi resmi tetap dihitung server setelah simpan.
- Detail menampilkan timeline status tanpa timestamp tahap buatan, rincian snapshot, pembayaran dan riwayat percobaan. Aksi mengikuti state/peran; pickup hanya ditawarkan setelah lunas. Nota 58/80mm tetap memakai route/print standalone.
- Shift menampilkan saldo tersimpan, status, catatan dan selisih Kurang/Lebih/Sesuai; tutup/review dikonfirmasi tanpa menghitung ulang uang di view.
- Komponen reusable KPI/badge/empty state/section/form/select/pagination/service-row/confirmation; CSS dan JS lokal melalui Vite. Dialog mendukung keyboard, Escape/backdrop/cancel, fokus kembali, dan reduced motion.
- Tidak mengubah controller, route, model, middleware, validasi, database/migration/seeder, isolasi usaha/cabang, atau perhitungan keuangan.
- Batas data untuk PR lanjutan: minimum_weight tersimpan belum diterapkan OrderController; kas masuk langsung belum disediakan controller halaman shift. Tidak menambah aturan minimum, agregasi/query view atau angka nol fiktif. UI shift menyatakan rincian belum tersedia sampai informasi penutupan tersedia. Rincian di docs/uiux/stage-b/README.md.

## Verifikasi Tahap B (historis)
- npm ci dan npm run build berhasil (Vite 7.3.7, CSS 63,47 kB / gzip 14,91 kB; JS 67,28 kB / gzip 24,85 kB).
- `php artisan test`: **58 tes lulus, 517 assertions**, PHP 8.5.12/MariaDB 11 pada laundryku_testing terisolasi. Tujuh StageBPresentationTest ditambahkan; seluruh regresi lama tetap dijalankan.
- `php artisan view:cache` dan `git diff --check`: berhasil.
- Playwright/Chromium: 14 kelompok pemeriksaan alur termasuk form invalid/multi-layanan, pembayaran/cancel tepat satu request, progres status, retry/penolakan berulang, konfirmasi Pemilik, penutupan/review kas dan nota 58/80mm.
- Responsif 39 kombinasi (36 halaman/peran/lebar dan 3 kasus pagination) pada 375/768/1280 tanpa overflow root tak disengaja. axe-core pada 21 keadaan Tahap B/dialog: 0 pelanggaran pada tag WCAG A/AA/2.1AA/2.2AA yang diperiksa. Tidak ada error JS.
- 32 screenshot sebelum/sesudah dan hasil browser ada di docs/uiux/stage-b. Semuanya data sintetis dari controller pada database pengujian. Database utama tidak diakses/diubah, tidak menjalankan migrasi manual atau mengubah seeder.
- Belum diuji manual pengguna/pembaca layar/perangkat selain Chromium/printer fisik atau konkurensi multiproses. Hasil otomatis bukan sertifikasi seluruh aplikasi.

## Catatan penerapan fitur data sebelumnya (bukan perubahan Tahap A)
- Migrasi tambahan `2026_11_09_160000_add_reconciliation_and_payment_attempts.php` hanya menambah kolom nullable dan tabel riwayat. Tidak ada backfill, UPDATE, atau DELETE data nyata pada up(). Migrasi tidak dijalankan pada database utama.
- Sebelum penerapan terjadwal, lakukan backup dan review skema sesuai prosedur setempat. Hentikan sementara transaksi selama penerapan kode/skema bersama; jangan menggunakan kode baru sebelum skema yang dibutuhkan tersedia.
- Pemilik memeriksa pembayaran lama melalui halaman rekonsiliasi. Pengaitan ke shift final sengaja tidak tersedia; pengecualian eksplisit menyimpan alasan dan tidak mengubah saldo final. Koreksi saldo final terpisah belum diimplementasikan.
- File utama: PaymentReconciliationController, PaymentController, CashShiftController, OrderController, Payment/PaymentAttempt, routes/web.php, view rekonsiliasi/detail pesanan/layout, migrasi tambahan, tests/Feature, tests/Support/PaymentFixtures, phpunit.xml, dan tests/TestCase.php.

## Prioritas berikutnya
- Review PR Tahap C dan lakukan UAT tanpa merge otomatis. Build aset melalui npm ci dan npm run build; tidak ada perubahan database untuk Tahap C.
- Tahap C diimplementasikan pada bagian berikut; lanjutkan pemeriksaan pembaca layar, perangkat fisik dan pengujian pengguna.
- Penyempurnaan minimum berat informatif dan ringkasan kas aktif diimplementasikan pada PR khusus berikut; lanjutkan review dan Black Box manual, tanpa minimum charge atau hitung ulang transaksi lama.
- Pengujian manual TA tetap mengikuti BLACKBOX_TEST_PLAN.md; screenshot dan tes otomatis bukan bukti seluruh skenario manual.

## Sinkronisasi
- Codex Website bekerja melalui GitHub. Setelah perubahan Codex digabung di GitHub, tarik perubahan ke folder lokal dengan Git, lalu minta ChatGPT memeriksa file dan tes.
- Perubahan pada folder lokal tidak otomatis muncul di Codex Website sebelum di-commit dan di-push.
- Jangan menulis klaim 'lulus' sebelum benar-benar menjalankan pengujian.

## Konteks cabang aktif
- Branch `feat/active-branch-context` dari main `a431c9f`. Pemilik memilih Semua Cabang atau cabang aktif milik usahanya melalui header POST + CSRF; Kasir hanya melihat cabang penugasan.
- `ActiveBranchContext` dan middleware `ResolveActiveBranch` memvalidasi akun/usaha/penugasan serta sesi setiap request. Sesi dinamespace per akun/usaha dan direset login/logout/setup. Pilihan kedaluwarsa dibersihkan: GET kembali ke gabungan dengan peringatan, POST mutasi gagal tanpa menulis. Pengalih memakai whitelist redirect GET dan membuang old input saat cabang berubah.
- Query dashboard, pesanan/pembayaran/nota, pelanggan, stok/pengajuan koreksi, pengeluaran, shift, rekonsiliasi, laporan/ekspor mengikuti cabang sebelum pagination/agregasi. Semua Cabang mempertahankan agregat serta filter laporan historis; filter URL tidak dapat mengganti cabang aktif tertentu.
- Form Pesanan Baru tidak lagi memiliki dropdown cabang. Backend mengabaikan branch_id kiriman dan memakai konteks sah; pelanggan wajib satu cabang. Semua Cabang meminta pemilihan header sebelum pembuatan pesanan/pelanggan/stok/pengeluaran. Update historis tidak memindahkan identitas cabang.
- File utama: service/middleware/controller pengalih, controller operasional dan auth/setup, routes/bootstrap, komponen header/branch-required, view formulir/laporan/layout, CSS dan order-composer JS, `ActiveBranchContextTest`, `docs/branch-context`.
- Hasil akhir: **69 tes / 671 assertion lulus**, database terisolasi `laundryku_testing`; Vite build, view:cache dan diff --check berhasil. Browser Chromium desktop 1440×1000/mobile 390×844: 10 screenshot, CSRF 419 tanpa token, navigasi/keyboard/pemisahan peran berhasil, nol error JS/overflow horizontal. Axe WCAG 2.x A/AA tidak menemukan pelanggaran pada 10 tampilan teruji.
- Tidak mengubah migration/model/skema, tidak menjalankan migrasi manual, dan tidak mengakses database utama. Perhitungan pembayaran/shift tidak diubah; tes snapshot memastikan nilai historis tetap sama.
- Batasan: halaman administrasi usaha (layanan/akun Kasir/audit umum) tetap lingkup usaha; bukan data operasional per cabang. Mode Semua Cabang tetap dapat menindak record historis tertentu sesuai izin Pemilik lama. Belum uji pembaca layar/perangkat fisik atau konkurensi beberapa tab; konteks berbagi dalam satu sesi browser. Berikutnya review PR dan UAT, tanpa merge otomatis.

## UI/UX Tahap C — administrasi & laporan
- Branch `feat/uiux-stage-c` dari main `895a31b` (spesifikasi Tahap C, setelah konteks cabang aktif). Membaca AGENTS, UIUX_STAGE_C_SPEC, UIUX_REDESIGN_SPEC, PROGRESS dan CHANGELOG sebelum implementasi.
- Pelanggan: pencarian/pagination, kontak, form tambah/edit dengan catatan, error terasosiasi dan old input; cabang tetap read-only. Pengeluaran: form kategori/tanggal/nominal dan daftar responsif dengan konteks cabang. Gate Semua Cabang dipertahankan.
- Stok: KPI dari paginator/collection/pending yang sudah disediakan controller, ringkasan menipis **khusus halaman tampil** diberi label eksplisit; kartu barang dengan jumlah/satuan/status dan details mutasi. Pengajuan koreksi tetap menunggu Pemilik; review memakai dialog konfirmasi yang mempertahankan tombol keputusan.
- Layanan/harga dan akun Kasir: hierarki form/tabel, status aktif/nonaktif, persyaratan dan validasi; password tidak direpopulasi. Penugasan cabang akun tetap form konfigurasi Pemilik, terpisah dari cabang kerja.
- Pendapatan/operasional: filter periode/cabang reusable, KPI dari data nyata, catatan basis tanggal, ekspor CSV/PDF/Excel melalui route lama, tabel geser berlabel. Rekonsiliasi: ringkasan, panduan, bukti/alasan wajib, shift tanpa pilihan otomatis, konfirmasi, old input per pembayaran dan histori tetap. Audit: detail JSON escaped melalui disclosure, tidak mengubah data audit.
- Komponen baru form-control/data-table/report-filter/workspace-context memakai tokens A dan KPI/status/empty/pagination/confirmation B. CSS terpusat, ikon inline orisinal, label region tabel dari caption melalui JS Vite. Tidak ada dependensi/CDN produksi baru.
- File: view customers/inventory/expenses/services/owner.cashiers/reports/payments.reconciliation/audit, komponen UI dan icon/status, app.css/app.js, StageCPresentationTest, serta docs/uiux/stage-c.
- Verifikasi akhir: npm ci/build berhasil; **74 tes / 740 assertion lulus** pada laundryku_testing (PHP 8.5.12/MariaDB 11), view:cache dan diff --check berhasil. Lima tes tambahan memastikan pagination, validasi/old input per form, password tidak ditampilkan, kondisi kosong dan otorisasi; suite finansial/cabang lama tetap dijalankan.
- Browser Chromium: 73 kondisi pada 375/768/1280px, termasuk Pemilik/Kasir, kosong/terisi/validasi, konfirmasi cancel/accept (satu POST), rekonsiliasi/histori, 403 menu Pemilik dan ekspor dengan konteks/legacy filter. Nol overflow root dan error JS; axe pada 58 kondisi, nol pelanggaran WCAG A/AA/2.1/2.2 yang diuji. Tabel geser diuji dengan keyboard. Satu overflow audit mobile ditemukan dan diperbaiki sebelum pengujian final.
- 42 screenshot: 18 sebelum dan 24 sesudah, pada desktop/mobile, data sintetis dari database pengujian. Laporan, skrip browser dan hasil mesin tersedia di docs/uiux/stage-c/README.md.
- Tidak mengubah app/controller/model/middleware/service/route, validasi server, migration/seeder, DB utama, logika/otorisasi/cabang/perhitungan, atau nota thermal. Tidak menjalankan migrasi manual.
- Batasan: belum UAT/pembaca layar/browser lain/printer/perangkat fisik; axe bukan sertifikasi menyeluruh. Riwayat mutasi stok individual tidak disediakan controller sehingga tidak dibuat di UI; rincian agregat yang tersedia tetap pada laporan operasional. Minimum_weight dan rincian kas masuk aktif tetap tindak lanjut terpisah. Berikutnya review PR dan Black Box manual sesuai BLACKBOX_TEST_PLAN.

## Penyempurnaan sebelum Black Box
- Branch `feat/pre-blackbox-refinements` dari main `41f47f0`, setelah PR #6. Membaca AGENTS, SPEC_PRE_BLACKBOX_FIXES, PROGRESS dan BLACKBOX_TEST_PLAN.
- Pilihan layanan kg menampilkan minimum_weight dan aturan berat asli. Baris/ringkasan pesanan memberi informasi non-blocking di bawah minimum; quantity tidak diubah. Unit item tidak memakai minimum kg. Harga/validasi OrderController tetap: 0,5 × 8000 = 4000; 2,5 × 8000 = 20000; gabungan 0,5 kg + 2 barang bertarif15000 = 34000.
- Minimum historis belum disnapshot pada item; detail/nota tetap memakai quantity/unit_price/subtotal lama, tanpa menempelkan minimum konfigurasi terkini pada transaksi historis. Tidak mengubah nota atau menambah migrasi snapshot.
- Shift OPEN menampilkan agregat server tunai paid terhubung, jumlah pembayaran dan saldo awal + penerimaan terhubung. Label jelas sementara saat muat halaman; selisih belum dihitung sebelum uang fisik/penutupan. Pemilik melihat ringkasan open sesuai konteks, Kasir hanya shift miliknya termasuk riwayat dan tidak melihat shift penugasan cabang sebelumnya.
- Helper CashShift `paidCashPayments` dan `unreviewedHistoricalCash` menyatukan query display/close dengan kriteria baseline yang sama. Close tetap mengunci shift sebelum memeriksa historis/menghitung sum; rumus round, audit, urutan transaksi dan review tidak diubah. GET tidak menyimpan expected_cash/difference atau mengagregasi ulang shift final.
- Tunai tanpa shift tidak dihitung. Historis relevan yang belum ditinjau memberi peringatan menuju proses Pemilik; unallocated tetap tidak masuk kas dan assignment eksplisit hanya masuk shift tujuan sekali. Transfer/QRIS, pending/rejected dan ID shift lain dikecualikan.
- File: CashShiftController/CashShift, service-row/create order/order-composer.js, shifts/index/app.css, PreBlackboxRefinementsTest/StageBPresentationTest, BLACKBOX_TEST_PLAN, docs/pre-blackbox. Tidak mengubah schema/migration/seeder, transaksi utama, payment logic, atau konteks cabang aktif.
- Validasi: npm ci/build, view:cache, diff --check berhasil; **82 tes / 809 assertion lulus** di laundryku_testing. Delapan tes fitur baru mencakup berat, mixed units, snapshot, live cash/metode/status/ID shift/cabang/usaha, overlap, saldo final -2000, review, rekonsiliasi dan scope penugasan lama. Close diuji memasukkan penerimaan baru setelah halaman dibuka.
- Browser Chromium desktop1280/mobile375: 8 kondisi axe tanpa pelanggaran, nol overflow/error JS; submit berat0,5 menghasilkan4000, gabungan34000, saldo aktif140000 dan warning historis benar, Pemilik All/Cabang Selatan tetap scoped. Empat screenshot sintetis, skrip dan hasil ada di docs/pre-blackbox.
- BB-41–BB-52 ditambahkan, semuanya **Belum diuji manual**. Database utama tidak diakses; tidak menjalankan migrasi manual. Berikutnya review PR dan Black Box oleh pengguna laundry. Ringkasan bukan real-time (muat ulang diperlukan); belum uji pembaca layar/perangkat/printer fisik atau konkurensi multiproses. Jangan merge otomatis.

## Lingkungan Black Box manual
- Branch `feat/manual-blackbox-environment` dari main `a054840`. Membaca AGENTS, BLACKBOX_TEST_PLAN, BLACKBOX_MANUAL_GUIDE, PROGRESS sebelum implementasi.
- Launcher `php scripts/blackbox.php setup|advanced|status|serve` hanya menerima command/host/port terbatas, tanpa reset/wipe/target database lain. .env.blackbox whitelist terpisah, APP_ENV blackbox, connection blackbox dan nama laundryku_blackbox exact. Koneksi khusus tidak memakai DB_URL/DB_DATABASE generik.
- Guard sebelum setup dan pada runtime memeriksa environment/default connection/config, SELECT DATABASE aktual serta SHOW GRANTS. Root/global privilege/schema lain/role/GRANT OPTION/wildcard schema ditolak; akun DB harus hanya schema literal laundryku\_blackbox. Engine DB menolak write ke database lain.
- APP_KEY lokal acak, cache config/route bersama dihindari, storage/session/cookie/cache/view/log/bukti terisolasi di storage/blackbox. File kredensial/key/evidence diabaikan Git. Profil utama dan PHPUnit tidak diarahkan ulang.
- Setup memakai advisory lock dan hanya schema kosong: migrasi forward yang sudah ada lalu fixture transaksi; tidak memakai seeder umum dan menolak setup ulang tanpa menimpa data. Kegagalan DDL parsial ditinggal untuk peninjauan, tidak dihapus otomatis.
- Profil awal:1Pemilik/2cabang/2Kasir/4pelanggan/3layanan/2stok/6pesanan/2shift. Minimum2kg/tarif8000, order0,5kg4000, cashA25000+15000/expected140000. Akun bb.pemilik/bb.kasir.a/bb.kasir.b memakai password lokal pilihan penguji, tidak dikomit.
- Advanced opsional append-only untuk historis/retry/overlap/usaha asing, diaktifkan sesudah tahap dasar. Pengulangan ditolak. Dokumentasi menjelaskan akun/fixture tambahan, kondisi negatif/nonaktif yang masih memerlukan persiapan penguji dan dependensi waktu/shift.
- BLACKBOX_MANUAL_GUIDE dan prasyarat BLACKBOX_TEST_PLAN kini menunjuk laundryku_blackbox (bukan laundryku_testing). docs/blackbox memuat setup Laragon/Linux/container, urutan52, templateCSV52ID unik dan pola screenshot. Seluruh hasil aktual/penguji/waktu/gambar kosong; status **Belum diuji manual**.
- Verifikasi aktual: **98 tes / 1.120 assertion lulus** pada laundryku_testing. Unit guard menolak protected DB/URL/override/grant/cache dan memeriksa isolasi key/sesi serta template kosong. Setup nyata pada MariaDB manual terpisah berhasil; setup ulang/advanced ulang ditolak tanpa perubahan. Status fixture manual tetap sama setelah PHPUnit.
- Dua schema canary sintetis bernama laundryku/laundryku_testing hanya pada server manual disposable dipakai untuk membuktikan penolakan write oleh akun terbatas; ini bukan server/data utama atau PHPUnit sebenarnya. Root hanya dipakai provisioning server disposable, bukan aplikasi/launcher.
- Smoke browser otomatis berhasil login3akun, cookie khusus, saldoA140000 dan isolasi daftarA/B; view:cache/diff --check lulus. Tidak ada hasil52kasus manual diisi. Ruang disk sempat habis saat membuat container PHP tambahan; hanya container preview PHP lama yang tidak dipakai dihapus, semua container database dipertahankan, pemeriksaan dilanjutkan pada container manual.
- File: config/database, AppServiceProvider guard blackbox-only, app/Support/Blackbox, scripts/blackbox*, .env.blackbox.example/.gitignore, BlackboxSafetyTest/BlackboxFixtureGuardTest, docs/blackbox, panduan/PROGRESS/CHANGELOG. Tidak mengubah route/controller/logika uang/validasi/schema migration atau seeder aplikasi umum. Database utama tidak diakses/diubah; hanya schema manual kosong yang diinisialisasi.
- Batasan: belum UAT/hasil manual/pengujian printer atau stress multiproses; tidak ada reset/resume otomatis schema parsial. Instance verifikasi sudah advanced, profil baru dari setup kosong tetap profil awal. Berikutnya penguji menjalankan urutan dan mencatat bukti nyata. PR terpisah, jangan merge otomatis.

## Penyelarasan tampilan halaman dalam (12 November 2026)
- Seluruh halaman aplikasi berbasis `layouts.app` kini memuat lapisan visual akhir `resources/css/interior-unified.css` setelah semua stylesheet sebelumnya. Tujuan: konsistensi tema biru CoachPro pada kartu, tombol, formulir, tabel, status, laporan, shift, pesanan, stok, pelanggan, dan profil, termasuk mobile.
- `vite.config.js` dan `components/layout/head.blade.php` diperbarui agar stylesheet benar-benar terbangun dan dimuat terakhir. Nota thermal standalone dan halaman tamu tidak disentuh.
- Build Vite, cache Blade, dan diff check berhasil. Perubahan ini belum mendapat audit visual screenshot semua halaman; tes Laravel sedang diperiksa terpisah. Belum ada perubahan bisnis, skema, atau database utama.
- Verifikasi final: `php artisan test --compact` selesai dengan **106 tes lulus / 1.172 assertions**, exit code 0 pada lingkungan pengujian yang dikonfigurasi; bukan Black Box manual.
- Lanjutan 12 November: audit struktur Blade Pesanan Detail, Shift Kasir, Rekonsiliasi, Laporan Operasional, Stok, Riwayat Aktivitas; penyelarasan tambahan jarak/grid, panel, heading, tabel horizontal mobile, detail JSON, konfirmasi dan status melalui interior-unified.css. `npm run build`, `php artisan view:cache` dan `git diff --check` berhasil. Belum melakukan inspeksi screenshot setiap halaman atau pengujian printer fisik. Server Black Box tetap pada port 8086; tanpa reset database.

## Audit lanjutan 12 November 2026
- Meninjau struktur 6 halaman dalam: detail pesanan, shift, rekonsiliasi pembayaran, laporan operasional, stok dan riwayat aktivitas. Mengidentifikasi kebutuhan konsistensi struktur judul, tabel, badge, konten panjang dan layout mobile.
- Menambah aturan presentasi pada `resources/css/interior-unified.css` untuk panel rekonsiliasi, rincian order, informasi shift, stok, laporan, audit payload, informasi profil, fokus keyboard, dan konten pada lebar kecil.
- Menjalankan ulang `npm run build`, `php artisan view:cache`, dan `git diff --check`: berhasil. HTTP halaman login Black Box 200. Screenshot login mobile headless disimpan lokal di `storage/blackbox/ui-login-mobile.png`. Belum ada audit browser tersertifikasi atas seluruh halaman dalam; tidak mengklaim semua halaman sudah identik per piksel.
- Hanya CSS dan dokumentasi. Tidak ada tindakan tulis pada database uji maupun utama.
- Lanjutan responsif: aturan terakhir pada `interior-unified.css` menata heading, filter, kontrol, tabel berscroll berdasarkan jumlah kolom, KPI, dan grid pada 1024/700/390px. Build Vite, Blade cache, diff check, dan HTTP login Black Box berhasil. Audit otomatis halaman privat setelah login belum tersedia pada sesi ini; tidak mencatatnya sebagai pengujian yang sudah lulus.

## Pembayaran satu toko (18 November 2026, branch `feat/payment-single-store`)
- Keputusan terkini menggantikan aturan konfirmasi Pemilik pada uraian historis di atas: Pemilik atau Kasir cabang terkait yang tercatat sebagai pencatat pembayaran terbaru boleh memeriksa dan memutuskan pembayaran digital pending, hanya setelah dana masuk benar-benar diperiksa untuk konfirmasi lunas. Kasir lain dalam cabang yang sama tidak boleh memutuskan; penolakan tunai historis pending bukan bagian alur digital. Catatan verifikasi, aktor dan waktu disimpan pada percobaan serta audit; tanpa catatan status tetap pending. Pengecualian finansial dan rekonsiliasi historis tetap kewenangan Pemilik.
- Transfer baru dan retry transfer wajib mengunggah foto JPG/PNG/WebP maksimal 2 MB. Berkas tersimpan privat pada `payment_attempts` per percobaan; foto lama tetap dapat dilihat dengan kontrol usaha/cabang. Riwayat transfer lama tanpa foto tidak dipaksa diunggah ulang. Foto bukan bukti dana sudah diterima.
- Satu gambar QRIS statis diatur Pemilik untuk usaha/toko, tanpa konfigurasi per cabang. Nota thermal 58/80 mm hanya menampilkan gambar saat metode QRIS berstatus pending, bersama peringatan belum dibayar. Tidak ada perubahan status otomatis akibat scan/unggahan; gambar kosong menampilkan petunjuk, bukan QRIS palsu.
- Dua migrasi aditif hanya dibuat sebagai file: `2026_11_17_210000_add_proof_to_payment_attempts.php` dan `2026_11_18_000000_add_qris_image_path_to_business_settings.php`. Database utama belum dimigrasikan. Tes PHPUnit memakai MySQL terpisah `laundryku_testing` pada datadir scratch/port 33307 setelah guard `phpunit.xml` dan `tests/TestCase.php` dicek.
- Audit kode independen menemukan otorisasi lintas Kasir satu cabang, perubahan QRIS tanpa audit, kegagalan penyimpanan QRIS yang dapat menghapus gambar lama, penolakan tunai pending, serta JPEG rusak yang lolos. Otorisasi, form keputusan dan audit diperbaiki. JPEG yang dipotong kemudian diberi ulang penanda akhir masih lolos dekode GD standar; tes RED membuktikan hal ini. Pembacaan JPEG dari berkas dengan `gd.jpeg_ignore_warning=0` sekarang menolak kasus tersebut, serta tetap menerima JPEG biasa dan progresif. Pengaturan GD dikembalikan setelah pemeriksaan dan bila mode ketat tidak tersedia unggahan ditolak. Ini pemeriksaan decoder atas kasus yang diuji, bukan jaminan semua kemungkinan kerusakan JPEG. Simulasi rollback/retry transaksi memastikan hanya satu path berkas bukti dipakai.
- Saat penghapusan QRIS lama gagal, aplikasi mencoba ulang, mencatat peringatan di log dan menampilkannya kepada Pemilik tanpa membatalkan QRIS baru; pembersihan manual mungkin diperlukan. Pengujian terbaru pada MySQL `laundryku_testing` terisolasi: `php artisan test --compact` **164 lulus, 1.618 assertions**. `npm run build`, `php artisan view:cache`, lint PHP terarah, serta `git diff --check` lulus pada verifikasi akhir. Validasi gambar memerlukan ekstensi PHP GD. Tidak ada pengujian browser login penuh atau hasil cetak fisik.
- Percobaan perubahan lanjutan pada `AGENTS.md` diblokir dan tidak diulangi. Aturan otorisasi Kasir yang berlaku dijelaskan pada spesifikasi dan pengujian.
- Tiga berkas awal (`head.blade.php`, `vite.config.js`, `interior-unified.css`) cocok SHA-256 manifest backup `working-tree-d209e99_2026-11-17_20-15-45_+0700`; `CHANGELOG.md` dan `PROGRESS.md` mempertahankan isi awal sebagai prefix dan hanya ditambah pembaruan proyek. Tidak ada commit/push, dependency baru atau migrasi DB utama. QRIS nyata belum diunggah, cetak/scan printer fisik dan BB-01 sampai BB-63 belum diuji manual.

## Perbaikan audit ekspor dan nominal pesanan (20 November 2026)
- Ekspor pendapatan dan operasional XLSX menyimpan seluruh kolom teks dinamis sebagai string eksplisit; nilai angka tetap numerik. CSV pendapatan memberi awalan apostrof pada teks dinamis yang diawali formula (termasuk setelah whitespace awal), sehingga spreadsheet tidak menafsirkan sel tersebut sebagai rumus. Nilai asli di database tidak berubah. File: `app/Support/SpreadsheetText.php`, `ReportController.php`, `OperationalExportController.php`.
- `OrderController::store` memakai desimal presisi untuk harga × kuantitas dan total, serta menolak input bila subtotal baris atau total melampaui batas `DECIMAL(14,2)` sebelum INSERT. Kasus tepat pada batas tetap diterima. Tidak mengubah skema, nominal lama, atau tarif layanan.
- Tes regresi RED→GREEN menutup kasus formula pada laporan XLSX/CSV serta subtotal/total pesanan melebihi batas dan kasus tepat di batas: `ReportExportTest`, `OperationalReportTest`, `OperationalFlowTest`. Baseline sebelum perubahan: 145 lulus / 1.487 assertion; sesudah perubahan: **150 lulus / 1.528 assertion** pada MySQL uji disposable `laundryku_testing`, datadir Hermes scratch dan port 33347. Lint PHP terarah, `git diff --check`, build Vite, dan Blade cache lulus pada verifikasi setelah perubahan kode ini.
- Belum ada commit/push atau migrasi database utama. Bukti Black Box BB-01–BB-63 tetap belum dilaksanakan; keterpindaian QRIS nyata, nominal pecahan pada nota, serta koreksi stok menunggu perubahan saat stok bergerak masih tindak lanjut terpisah. Working tree awal pada `feat/payment-single-store` dipertahankan.

## Nota presisi rupiah (20 November 2026)
- Nota cetak di `resources/views/orders/receipt.blade.php` kini mempertahankan dua digit pecahan pada harga satuan, subtotal baris, dan total. Uji RED pada nilai tersimpan Rp1.234,50 membuktikan nota lama membulatkannya menjadi Rp1.235; perubahan format membuat nota 58/80 mm menampilkan Rp1.234,50. Tes regresi baru berada pada `tests/Feature/PreBlackboxRefinementsTest.php`.
- Setelah perubahan ini, pada MySQL uji disposable `laundryku_testing` (port 33347, datadir scratch yang diverifikasi): **151 tes lulus / 1.538 assertion**. Cache Blade dan `git diff --check` lulus. Build Vite lulus pada kode sebelum perubahan format nota (view ini tidak dibundel Vite); tidak ada tes printer fisik atau perubahan database operasional. Review independen atas ekspor, nominal, dan nota masih berlangsung.

## Koreksi temuan review CSV (20 November 2026)
- Reviewer independen menemukan bahwa `fputcsv` dengan escape backslash bawaan dapat membuat nama pelanggan `safe\\";=1+1;tail` terurai menjadi kolom CSV tambahan berawalan formula pada pembaca RFC. Tes regresi `test_csv_export_keeps_backslash_quote_delimiters_inside_customer_name` gagal pada perilaku lama (8 kolom, seharusnya 6), lalu lulus setelah kedua pemanggilan `fputcsv` di `ReportController.php` memakai escape kosong secara eksplisit. Ulasan ulang independen atas koreksi masih berlangsung.
- Koneksi database uji `laundryku_testing` port 33347 dan datadir scratch diverifikasi lagi sebelum pengujian; **152 tes lulus / 1.542 assertion**. Cache Blade dan `git diff --check` lulus. Reviewer tidak menemukan kesalahan pada batas total pesanan; ia mencatat risiko terpisah pada penutupan shift tunai besar (total bisa melebihi `DECIMAL(14,2)`), belum diperbaiki.

## Batas saldo shift tunai (23 November 2026)
- Review terdahulu menunjukkan penutupan shift dapat gagal dengan SQLSTATE[22003] jika `opening_cash + SUM(pembayaran tunai)` melampaui batas `DECIMAL(14,2)`. Test request-level RED membuktikan shift gagal ditutup tanpa pesan validasi; `CashShiftController::close` sekarang memakai `BigDecimal` dan memberi error `closing_cash` sebelum UPDATE, dengan state shift/audit tetap utuh. Satu tes RED tambahan membuktikan pembayaran tunai sebelumnya dapat diterima walau akan membuat shift tak dapat ditutup; `PaymentController::record` kini menolak pembayaran tersebut sebelum menyimpan Payment/Attempt/Audit, di bawah lock shift yang sama. Keduanya lulus setelah perbaikan.
- Database uji `laundryku_testing` pada port 33347 dan datadir scratch lama kembali dijalankan serta diverifikasi sebelum tes. Suite penuh setelah kedua perubahan: **154 lulus / 1.555 assertion**; `php artisan view:cache`, `npm run build`, lint dua controller dan `git diff --check` lulus. Review independen terbaru sedang berjalan. Ini tidak memigrasikan database operasional, mengunggah QRIS nyata, atau menguji printer fisik. Working tree awal tetap dipertahankan; belum ada commit/push.

## Koreksi jalur lain saldo shift (23 November 2026)
- Review independen atas batas shift mendapati dua jalur tersisa: `SUM` biasa dapat membaca snapshot MySQL REPEATABLE READ lama pada transaksi pembayaran tunai yang bersaing, dan pengaitan pembayaran tunai historis dapat melampaui batas saldo. Uji koneksi MySQL terisolasi menunjukkan pembacaan `SUM` biasa bernilai 0.00 sementara pembacaan `SUM ... FOR UPDATE` bernilai 6.00 pada transaksi yang sama setelah transaksi lain commit; karena itu agregat pada `PaymentController` sekarang memakai locking read di bawah lock shift.
- Tes RED rekonsiliasi membuktikan pembayaran lama dapat dikaitkan meskipun saldo shift menjadi lebih besar dari `DECIMAL(14,2)`. `PaymentReconciliationController` sekarang membandingkan `opening_cash + pembayaran tunai shift + nominal yang dikaitkan` dengan batas memakai `BigDecimal` dan locking read, sebelum mengubah pembayaran/audit. Tes terarah lalu suite penuh lulus **155 tes / 1.560 assertion** pada `laundryku_testing` port 33347 dengan datadir scratch yang diverifikasi. Cache Blade, lint PHP berkas terkait, dan `git diff --check` lulus; build Vite terakhir lulus sebelum koreksi backend ini. Review independen lanjutan masih berlangsung; uji interleaving dua request end-to-end belum dibuat. Tidak menyentuh database utama, tidak commit/push.

## Pembacaan terkini saat penutupan shift (23 November 2026)
- Tes regresi request `test_shift_close_reads_cash_receipts_with_a_current_locking_read` gagal karena penutupan shift masih menjalankan `SUM(amount)` biasa, yaitu pembacaan snapshot dalam MySQL REPEATABLE READ. `CashShiftController::close` kini membaca agregat tunai dengan `FOR UPDATE` setelah lock shift, serupa pembayaran dan rekonsiliasi. Tes terarah dan suite penuh lulus: **156 tes / 1.564 assertion** pada database uji terisolasi yang diverifikasi; cache Blade, lint controller, dan `git diff --check` lulus. Dua request HTTP pembayaran tunai dengan akun/sesi terpisah dikirim bersamaan ke dua proses server uji pada shift yang sama (`opening_cash` Rp999.999.999.990,00; masing-masing pembayaran Rp6,00); satu mendapat HTTP 200, satu HTTP 422, dan pembacaan database menegaskan tepat satu pembayaran Rp6,00 serta saldo Rp999.999.999.996,00. Fixture sintetis dihapus dan terverifikasi, kedua server uji dihentikan. Percobaan awal ini belum mengendalikan posisi kedua request terhadap lock shift.

## Konkurensi terkendali dan review lanjutan
- Pengujian HTTP terisolasi berikutnya menahan lock shift dalam transaksi terpisah, memulai dua request pembayaran di dua server dan sesi berbeda, lalu memastikan **kedua request sudah memegang lock order** (2/2) sebelum lock shift dilepas. Hasilnya HTTP 200 dan 422; pembacaan ulang menunjukkan tepat satu pembayaran Rp6,00, saldo Rp999.999.999.996,00, shift tetap terbuka. Fixture sintetis dihapus dan diverifikasi; kedua server dihentikan. Ini menguji interleaving pada lock yang disengaja, bukan bukti semua kemungkinan race, terutama penutupan shift bersamaan dengan rekonsiliasi.
- Reviewer awal mendapati `CashShiftController::close` masih memakai `sum()` biasa pada versi sebelumnya; tes regresi RED→GREEN dan perubahan `SUM ... FOR UPDATE` menutup temuan tersebut. Review independen susulan terhadap kode terkini menyatakan tidak menemukan cacat konkret pada jalur pembayaran, pengaitan kas lama, dan penutupan shift; reviewer tidak menjalankan tes DB atau uji konkurensi close-versus-assignment. Suite akhir yang dijalankan ulang di database scratch terverifikasi: **156 tes / 1.564 assertion lulus**, cache Blade dan `git diff --check` lulus. Tidak ada commit/push atau perubahan database operasional.

## Konkurensi penutupan shift versus rekonsiliasi (23 November 2026)
- Dua harness HTTP terpisah dengan fixture sintetis di database uji terverifikasi menahan lock shift dalam transaksi tersendiri, mengirim permintaan penutupan oleh Kasir dan pengaitan kas historis oleh Pemilik pada dua proses server, lalu melepas lock. Urutan pengaitan dahulu → penutupan menghasilkan HTTP 200/200, `expected_cash=124000.00`, `difference=-24000.00`, pembayaran tertaut dan dua audit. Urutan penutupan dahulu → pengaitan menghasilkan HTTP 200/422, `expected_cash=100000.00`, pembayaran tetap tidak tertaut, dan hanya audit penutupan. Kedua request masih pending sebelum lock dilepas; urutan tepat akuisisi kedua waiter tidak diinstrumentasi. Fixture dihapus dan diverifikasi, server dihentikan. Harness sementara berada di scratch, belum dijadikan tes otomatis dalam repo; tidak ada perubahan kode produksi atau database utama.

## Regresi konkurensi yang dapat dijalankan ulang (24 November 2026)
- Harness sebelumnya hanya berada di scratch dan belum menegaskan antrean kedua request. Sekarang `tests/Concurrency/ShiftCloseAssignment.php`, `shift_close_assignment.py`, dan `README.md` menyimpan prosedur uji terpisah dari PHPUnit. Menggunakan MySQL 8 uji baru `laundryku_testing` di datadir scratch `laundryku-concurrency-db`, port 33348; koneksi nyata (database, port, datadir) diperiksa sebelum migrasi dan fixture. Tidak menggunakan database utama atau datadir MySQL audit sebelumnya.
- Dua request HTTP terautentikasi memakai server dan sesi terpisah; pemantau `performance_schema.data_lock_waits` memastikan kedua transaksi antre pada `cash_shifts.PRIMARY` sebelum lock shift dilepas, sehingga kedua urutan diuji dengan sengaja. Pengaitan dahulu: HTTP 200/200, saldo final 124000.00, selisih -24000.00, dua audit. Penutupan dahulu: HTTP 200/422, saldo final 100000.00, pembayaran tetap tidak tertaut, hanya audit penutupan. Kedua skenario lulus; fixture dihapus dan server HTTP dihentikan. PHPUnit penuh dijalankan ulang pada database uji terisolasi yang sama: **156 tes / 1.564 assertion lulus**. `php -l` pada helper dan `git diff --check` lulus. Berkas kredensial pengujian tetap di scratch, bukan repo; tidak ada commit/push atau migrasi operasional.
- Cakupan tes ini hanya dua urutan transaksi pada fixture sintetis, bukan semua kemungkinan deadlock atau validasi di printer/spreadsheet nyata.

## Penguatan keselamatan harness konkurensi (25 November 2026)
- Review harness menemukan empat celah: fixture bisa commit sebelum berkas ID berhasil ditulis, `assert` Python hilang dengan `-O`, proses anak `php artisan serve` bisa tertinggal pada Windows, serta waiter tidak dikaitkan ke request/row sintetis. Fixture yatim dari tes lama di instance uji 33348 diperiksa, satu baris sintetis yang terverifikasi dihapus, dan pemeriksaan ulang menghasilkan `[]`; database operasional tidak diakses.
- Setup fixture kini menulis berkas ID **di dalam** transaksi dan menggagalkan transaksi jika tulis gagal. HTTP test memakai proses `php -S` langsung. Router uji khusus memverifikasi database/datadir/fixture dan menandai koneksi dari masing-masing request; pemantau lock mengaitkan `THREAD_ID`, ID koneksi request dan pemegang lock, serta `LOCK_DATA` primary key shift. Pemeriksaan HTTP dan state akhir memakai exception eksplisit, bukan `assert` yang hilang dalam mode optimasi.
- Verifikasi dijalankan pada MySQL **baru** `laundryku_testing`, port 33349, datadir `laundryku-concurrency-verify-db` di Hermes scratch, dengan guard identitas koneksi sebelum migrasi/tes. Enam tes keselamatan lulus pada Python biasa dan `-O`; kedua urutan HTTP lulus (200/200 saldo 124000.00; 200/422 saldo 100000.00), fixture dibersihkan dan proses HTTP dihentikan. Suite Laravel **156 tes / 1.564 assertion lulus**. Lint dua PHP helper, kompilasi Python, Blade cache, Vite build, dan `git diff --check` lulus. Hasil review independen versi baru masih menunggu; belum ada commit/push atau migrasi operasional.

## Penguatan lanjutan harness konkurensi (25 November 2026)
- Review independen menemukan enam risiko lanjutan pada harness: eksklusivitas fixture, kepercayaan pada ID cleanup, file sebelum commit, traversal path, kegagalan unlink, dan urutan cleanup saat waiter gagal. Guard path scratch menolak traversal; setup mereservasi fixture dengan pembuatan eksklusif dan menulis marker/ID di dalam transaksi. Pemeriksaan relasi bisnis/cabang/pengguna/pelanggan/shift/order/payment menolak ID pembayaran fixture lain sebelum penghapusan. Cleanup menangani berkas `creating` atau `ready` tanpa bisnis ter-commit setelah memverifikasi marker dan ketiadaan bisnis terkait; kegagalan unlink tidak lagi dilaporkan sukses. Saat waiter gagal, lock holder dilepas sebelum thread HTTP ditunggu selesai, lalu fixture dibersihkan.
- Verifikasi MySQL uji `laundryku_testing` port 33349, datadir scratch `laundryku-concurrency-verify-db` diperiksa oleh guard sebelum tes: **15 tes keselamatan lulus** dalam Python biasa dan `-O`; dua urutan HTTP lulus (pengaitan dahulu 200/200 dan saldo 124000.00, penutupan dahulu 200/422 dan saldo 100000.00). Laravel **156 tes / 1.564 assertion lulus**. Lint tiga PHP helper dan dua Python, Blade cache, build Vite, serta `git diff --check` lulus. Review independen atas versi terbaru masih berlangsung; ini bukan bukti semua interleaving atau pemulihan seluruh pola interupsi. Tidak ada operasi database utama, commit, atau push.

## Rekomendasi Langkah Selanjutnya
- Tindak lanjuti hasil review independen harness sebelum menyebut penguatannya final. Uji CSV/XLSX pada spreadsheet dan nota pada printer 58/80 mm; verifikasi QRIS nyata dan lakukan Black Box manual. Putuskan aturan bisnis koreksi stok tertunda sebelum perubahan semantiknya. Backup, review migrasi, dan persetujuan terpisah wajib sebelum database operasional disentuh.

## Mode satu lokasi, cabang lain segera hadir (26 November 2026)
- `config/features.php` menetapkan multi-cabang nonaktif. `ActiveBranchContext` memilih otomatis tepat satu cabang aktif usaha yang sama untuk Pemilik dan Kasir; nol atau lebih dari satu cabang aktif menghasilkan HTTP 403 agar tidak memilih lokasi yang keliru. Pilihan sesi lama tidak digunakan dalam mode ini. Tabel dan data cabang tetap utuh.
- Pengalih di menu profil diganti informasi lokasi kerja serta teks noninteraktif **“Cabang lain: Segera hadir”**. POST `/workspace/branch` ditolak HTTP 403. Filter cabang laporan, ekspor, serta rekonsiliasi disembunyikan dan parameter `branch_id` melalui URL ditolak oleh service. Form kasir tidak menerima pilihan cabang; penugasan baru diambil dari konteks server. Pesan keadaan kosong kasir menyesuaikan mode.
- File fitur: `config/features.php`, `app/Services/ActiveBranchContext.php`, `app/Http/Controllers/{ActiveBranchController,CashierController}.php`, komponen Blade topbar/branch-switcher/branch-required/report-filter, tampilan kasir/rekonsiliasi, dan `resources/css/coachpro-blue.css`. `tests/Feature/SingleLocationModeTest.php` memeriksa endpoint terlarang, lokasi otomatis, formulir, filter langsung, dan penolakan nol atau beberapa lokasi aktif; tes lama yang menguji perilaku multi-cabang mengaktifkan flag itu secara eksplisit agar cakupannya tetap terjaga.
- MySQL uji terisolasi diverifikasi pada `laundryku_testing`, port 33349, datadir di Hermes scratch sebelum tes; **163 tes / 1.613 assertion lulus** setelah perubahan terakhir. Vite build, `php artisan view:cache`, lint PHP fitur dan `git diff --check` lulus. Halaman login pada `127.0.0.1:8000` HTTP 200, tetapi area privat belum dicek secara visual/click-through karena browser tidak memiliki sesi login tersimpan. Domain `laundryku.test/login` tetap HTTP 500; penyebabnya belum didiagnosis di pekerjaan ini.
- Review kode independen mode satu lokasi sedang berlangsung. Tidak menjalankan migrasi atau mengubah database operasional; belum commit/push. Tes otomatis tidak menggantikan Black Box manual, printer, spreadsheet nyata, dan scan QRIS nyata.

## Rekomendasi Langkah Selanjutnya
- Tinjau hasil review kode dan uji tampilan privat di browser dengan sesi login yang disediakan melalui vault, termasuk mobile dan keyboard. Sesudah itu lanjutkan Black Box manual. Jika di kemudian hari ada lebih dari satu cabang aktif, tentukan lokasi operasional tunggal lewat prosedur data yang disetujui sebelum memakai mode ini; jangan pilih otomatis diam-diam atau menghapus data. Untuk migrasi operasional, lakukan backup, review migrasi, dan minta persetujuan terpisah.


## Penyegaran visual Ocean Glass (7 Desember 2026)
- Membaca panduan skill lokal `frontend-design`, `ui-styling`, `ui-ux-pro-max`, dan `design-system` dari `D:\AI-Skills\.agents\skills`. Arah visual memakai identitas Laundryku: navy/ocean dan teal dengan permukaan kaca yang terukur, hierarki tipografi jelas, kontras teks, dan layout responsif.
- Menambahkan `public/css/laundryku-glass.css` sebagai lapisan visual bersama setelah stylesheet Vite. Lapisan ini memperbarui sidebar dan navigasi, topbar dan menu akun, panel/kartu/KPI, tombol, tabel, form, filter, login, serta setup.
- Menambahkan Tailwind CDN sebagai utility layer dengan preflight dinonaktifkan agar reset Tailwind tidak merusak komponen Blade yang telah ada. Gaya inti tetap berada pada stylesheet lokal.
- Memperbarui `resources/views/components/layout/head.blade.php`, `resources/views/layouts/app.blade.php`, dan `resources/views/layouts/guest.blade.php`. Seluruh halaman yang memakai layout aplikasi memperoleh tema bersama; halaman login/setup ikut diselaraskan.
- Mempertahankan route, controller, validasi, middleware, otorisasi Pemilik/Kasir, isolasi usaha/cabang, perhitungan pembayaran/shift, JavaScript interaksi, serta layout cetak nota. Tidak mengubah migration, seeder, atau database.
- Salinan cadangan tiga file layout disimpan di `storage/app/ui-backups/2026-12-07`.
- Verifikasi: `npm run build` berhasil; `php artisan view:cache` berhasil; `php artisan test --compact` berhasil dengan **185 tes / 1.701 assertions** pada database pengujian yang ditentukan di `phpunit.xml`.
- Batas verifikasi: belum dilakukan inspeksi screenshot dan klik manual seluruh halaman/peran pada browser serta perangkat fisik. Tailwind CDN memerlukan koneksi internet untuk utility class; styling inti Ocean Glass tetap dilayani file CSS lokal.

## Perapian halaman login/setup dari pemeriksaan screenshot (7 Desember 2026)
- Varian logo pada layout tamu diganti ke logo putih agar terbaca di atas panel navy.
- Form setup dikelompokkan menjadi tiga baris dua kolom untuk desktop: nama usaha/pemilik, username/email, password/konfirmasi. Pada ponsel setiap pasangan kembali menjadi satu kolom.
- Kotak informasi setup kini memakai susunan ikon-teks sejajar, padding dan jarak yang lebih ringkas.
- Lebar kolom auth desktop dan ukuran kartu setup disetel ulang; panel cerita kiri dinaikkan sedikit agar komposisi lebih seimbang.
- Tidak mengubah nama field, endpoint, validasi, atau alur setup.
- Verifikasi: `php artisan view:cache` berhasil; tes terfokus Auth/Setup **5 tes / 31 assertions** lulus.
- Batas: screenshot pascaperubahan belum diambil dari browser; perlu refresh browser dan pemeriksaan visual akhir pada desktop serta ponsel.


## Penyesuaian visual ke referensi Dashboard V64 (7 Desember 2026)
- Referensi video diperiksa per frame. Arah yang diikuti: latar abu terang, panel putih bersih, navigasi pill horizontal, rail ikon ramping, kartu statistik membulat, aksen rose-magenta/violet, dan grafik analitik bernuansa pink/ungu.
- Mengganti topbar menjadi brand Laundryku + tab Overview/Activity/Manage/Operasional/Reports (Pemilik)/Account; pencarian dan profil tetap tersedia. Semua tujuan memakai route Laravel yang telah ada.
- Sidebar desktop menjadi rail ikon yang melebar saat hover/fokus; menu lengkap pada dialog mobile tetap disediakan. Menggunakan logo mark biru pada rail putih.
- Lapisan visual mengubah latar biru-glass menjadi abu terang, surface putih, shadow lembut, active pill hitam, kartu utama rose-violet, tombol charcoal, dan aksen grafik magenta/violet.
- Gradient grafik pendapatan diganti ke rose-violet tanpa mengubah nilai atau sumber data.
- Tidak mengubah route/controller, role check, transaksi, skema/data, ataupun kalkulasi. Belum menambahkan data diagram yang tidak tersedia dari controller.
- Verifikasi teknis dijalankan setelah perubahan Blade/CSS; pemeriksaan tampilan aktual pada browser dan UAT masih diperlukan.
- Menyelaraskan halaman login/setup dengan arah visual referensi: panel terang, kartu putih, teks charcoal, fokus rose, dan tombol charcoal; logo kembali memakai varian biru yang terbaca di permukaan terang.

## Penyesuaian dashboard referensi ke tema putih-biru (7 Desember 2026)
- Menambahkan `public/css/laundryku-blue.css` sebagai lapisan tema setelah CSS visual sebelumnya. Tampilan mengikuti komposisi referensi: rail ikon ramping di kiri, navigasi pill horizontal, header putih, kartu statistik putih, dan panel analitik.
- Mengganti aksen rose/pink/ungu serta active pill gelap menjadi gradasi biru, permukaan putih, dan latar biru sangat muda pada shell aplikasi, navigasi, kartu, tombol, tabel, input, drawer mobile, login, dan setup.
- Mengubah gradient grafik pendapatan pada dashboard ke biru muda/biru tanpa mengubah data, skala, atau kalkulasi grafik.
- Menyesuaikan warna theme browser dan warna utility Tailwind Laundryku di `resources/views/components/layout/head.blade.php`. Lapisan CSS baru dimuat setelah stylesheet tema sebelumnya agar tidak perlu menghapus komponen lama.
- Mempertahankan markup operasional, route, controller, validasi, hak akses Pemilik/Kasir, data, perhitungan pembayaran/shift, serta CSS cetak nota.
- Verifikasi: `npm run build` berhasil; `php artisan view:cache` berhasil; parser PostCSS membaca stylesheet baru; lint PHP untuk dua Blade yang disentuh berhasil; `php artisan test --compact` lulus **185 tes / 1.701 assertions**; rangkaian perintah berakhir dengan exit code 0.
- Batas verifikasi: belum dilakukan inspeksi screenshot dan klik manual seluruh halaman serta tampilan mobile menggunakan sesi login nyata.

## Koreksi alignment ikon dan perilaku sidebar (7 Desember 2026)
- Memperbaiki rail ikon: ikon menu dipusatkan dalam target 44px yang seragam, jarak vertikal dinormalkan, dan chevron submenu disembunyikan pada mode compact supaya tidak tampak seperti panah terpisah.
- Menambahkan sinkronisasi state hover/fokus desktop pada `resources/js/app.js`. Saat sidebar membuka, `.app-shell` mendapat state `sidebar-expanded` dan grid kolom berubah dari 76px menjadi 236px sehingga workspace ikut bergeser, bukan tertutup sidebar.
- Pada layar <=1024px, perilaku grid ekspansi desktop tidak diterapkan; navigasi tetap menggunakan drawer mobile yang sudah tersedia.
- CSS diberi versi cache-busting baru pada komponen head agar browser memuat perbaikan terbaru.
- Verifikasi: `node --check resources/js/app.js`, parse PostCSS stylesheet baru, `npm run build`, `php artisan view:cache`, dan `git diff --check` berhasil.
- UAT visual manual browser belum dilakukan; pengguna perlu refresh penuh untuk melihat perubahan.

## Migrasi styling ke Tailwind CDN (7 Desember 2026)
- Memindahkan style tokens, reset/layout, komponen, shell, halaman, motion, autentikasi, print, serta tema visual putih-biru ke komponen Blade inline `resources/views/components/layout/styles.blade.php`.
- `resources/views/components/layout/head.blade.php` sekarang memuat Tailwind Play CDN dan style component inline. Seluruh stylesheet eksternal lokal, Google Fonts stylesheet, dan daftar CSS Vite dihapus; Vite dipakai hanya untuk `resources/js/app.js`.
- `vite.config.js` hanya membangun JavaScript. Dependensi dev `@tailwindcss/vite` dan `tailwindcss` dihapus dari package.json/package-lock melalui npm uninstall.
- Landing page `welcome.blade.php` diganti dengan halaman Tailwind CDN putih-biru tanpa stylesheet lokal.
- Folder `resources/css` dan `public/css` aktif dihapus. Salinan stylesheet lama disimpan sebagai rollback di `storage/app/ui-backups/2026-12-07/tailwind-cdn-original`.
- Menghapus data URI gambar panah select agar tidak terdeteksi sebagai gambar QRIS dalam tes isolasi path; select memakai panah native.
- Verifikasi: Vite build berhasil dengan JS-only manifest; Blade cache berhasil; PHP lint pada layout/style/welcome berhasil; halaman login HTTP 200 dengan Tailwind CDN dan tanpa CSS lokal; pencarian view tidak menemukan stylesheet eksternal / CSS Vite; suite tes **185 passed / 1.701 assertions**.
- Catatan implementasi: style komponen lama tetap tersedia dalam satu blok inline `text/tailwindcss` untuk menjaga seluruh halaman operasional tanpa memuat file CSS eksternal. Utility styling baru menggunakan Tailwind CDN; migrasi markup halaman ke utility-only dapat dilakukan bertahap.

## Upgrade glassmorphism menyeluruh (7 Desember 2026)
- Menambahkan satu sistem glassmorphism global di dalam komponen Blade inline `resources/views/components/layout/styles.blade.php`, tanpa menambah stylesheet eksternal.
- Latar aplikasi/login memakai atmosfer radial biru, cyan, dan violet yang lembut; panel, kartu, KPI, tabel, navigasi, sidebar, topbar, form, tombol, badge, feedback, dropdown, dialog, dan drawer memakai lapisan frosted glass, blur/saturasi, border putih bercahaya, highlight bevel, dan shadow bertingkat.
- Hero dashboard dan KPI utama diberi hierarchy glass khusus, termasuk panel KPI biru.
- Form menggunakan permukaan translucent dengan fokus halo biru; tombol utama menjadi blue-glass, tombol sekunder berupa frosted chips.
- Halaman login/setup menggunakan panel kaca dua kolom yang lebih tegas.
- Media print secara eksplisit mengembalikan permukaan putih tanpa blur, backdrop-filter, atau bayangan agar nota dan laporan tetap terbaca.
- Verifikasi: `npm run build` berhasil; `php artisan view:clear` dan `view:cache` berhasil; PHP lint untuk layout head dan styles berhasil; login HTTP 200; HTML memuat Tailwind CDN dan Deep Glassmorphism system; tidak ada link stylesheet lokal. Suite regresi dimulai setelah perubahan ini.

## Perbaikan dropdown profil glass (7 Desember 2026)
- Akar masalah: aturan generik panel glass menimpa `.profile-popover` menjadi `position: relative`, padahal aturan layout awal membutuhkan `position: absolute`. Dropdown lalu masuk ke alur topbar, membuat navbar ikut memanjang.
- Menambahkan aturan khusus di akhir komponen inline `resources/views/components/layout/styles.blade.php`: popover absolute/fixed sesuai breakpoint, anchored ke profile menu, z-index tinggi, lebar maksimal 326px, max-height dan scroll internal.
- Memastikan topbar overflow terlihat dan profile-menu tetap flex item dengan ukuran konten sendiri, bukan didorong ukuran popover.
- Memperbaiki header popover: nama dan email ditampilkan sebagai dua baris dengan wrapping; item menu menjadi baris dengan tinggi dan padding konsisten; ikon chevron berputar saat terbuka.
- Menjaga cabang kerja sebagai nested details di dalam popover dan menata select agar tidak melebar.
- Verifikasi: Vite build sukses; Blade view clear/cache sukses; PHP lint styles berhasil; UiShellTest **5 passed / 55 assertions**; login HTTP 200; HTML memuat aturan absolute dan width popover; tidak ada CSS eksternal. Screenshot browser manual belum diambil.

## Audit dan perbaikan layout halaman setelah glassmorphism (7 Desember 2026)
- Mengidentifikasi aturan glass yang terlalu luas pada elemen form dan tabel. Gaya input kini dibatasi ke form pada `.app-body .main` dan `.guest-body .auth-card`; warna/permukaan tabel dibatasi ke tabel di `.app-body .main`, sehingga nota dan halaman dokumen mandiri tidak ikut terkena.
- Memastikan hover table hanya berlaku untuk baris tabel aplikasi, bukan semua `tbody tr`. Tabel operasional tetap dapat digeser horizontal dalam wrapper, dengan pembungkus yang tidak melebar melebihi konten.
- Menambahkan layout guards untuk dialog konfirmasi agar tetap centered di top layer; grid form, pembayaran, stok, shift, profil, dan rekonsiliasi sekarang menggunakan min-width yang aman dan menjadi satu kolom pada layar sempit.
- Memperbaiki pembungkusan teks panjang pada detail pembayaran, referensi, catatan, serta sel data agar tidak memaksa kartu melebar.
- Memperbaiki selector CSS cabang kerja agar tidak memuat nama selector khusus pada HTML kasir; markup branch picker tetap hanya dirender bagi owner.
- Verifikasi: Vite build berhasil; Blade view clear/cache berhasil; PHP lint styles berhasil; tes UX dashboard **3 passed / 16 assertions**; suite lengkap **185 passed / 1.701 assertions**; `git diff --check` berhasil.
- Batas verifikasi: browser screenshot/manual klik tiap route belum dilakukan; tes otomatis mencakup seluruh suite feature/unit yang tersedia.

## Perbaikan header halaman dan layout Shift (7 Desember 2026)
- Screenshot Shift memperlihatkan judul halaman terlalu besar/tidak konsisten dan tombol Rekonsiliasi Historis turun ke baris berikutnya. Akar penyebab: beberapa aturan `.page-heading h1` didefinisikan berulang dengan ukuran berbeda; `.operation-intro` hanya diberi warna/surface glass dan tidak diberi layout flex.
- Menambahkan sistem header final di akhir `resources/views/components/layout/styles.blade.php`: semua judul halaman konsisten 22px desktop, 21px tablet/mobile, 20px layar sangat kecil; spacing dan tinggi header distandarkan.
- `.operation-intro`, `.coach-order-intro`, dan `.composer-intro` kini memakai flex dengan area teks yang bisa menyusut dan tombol aksi tetap sejajar di kanan; pada layar sempit boleh wrap dengan ukuran tombol yang aman.
- Menata ulang section header supaya judul/deskripsi dan actions tetap terukur dan tidak saling mendorong.
- Halaman Shift: panel buka/tutup memakai dua kolom form + bantuan di desktop, satu kolom pada layar kecil; saldo aktif ditata menjadi tiga kartu dengan angka tabular dan wrapping; action tinjauan shift dibuat compact.
- Memperkuat min-width/max-width dan grid halaman detail/form/table agar tidak melebar dari workspace; layout module-split, module-two-column, detail-grid menjadi dua kolom desktop dan satu kolom mobile.
- Verifikasi: Vite build sukses; Blade view clear/cache sukses; PHP lint styles sukses; full test suite **185 passed / 1.701 assertions**, exit code 0; `git diff --check` sukses.
- Batas verifikasi: belum ada screenshot browser aktual setelah update; validasi visual berbasis sumber screenshot, markup Blade, stylesheet cascade, dan tes aplikasi.

## Fix penyebab CSS aplikasi tidak tampil tanpa proses Tailwind CDN (7 Desember 2026)
- Akar masalah utama ditemukan: seluruh 1.838 selector CSS aplikasi ditempatkan di elemen `<style type="text/tailwindcss">`. Browser tidak menerapkan elemen tersebut sebagai CSS standar sebelum JavaScript Tailwind Play CDN mentransformasikannya; ketika CDN gagal/tidak selesai dimuat, komponen halaman kehilangan styling.
- Mengganti elemen tersebut menjadi `<style>` native sehingga seluruh CSS komponen diterapkan langsung oleh browser, independen dari pemuatan Tailwind CDN. Tailwind CDN tetap dimuat untuk utility classes yang dipakai pada markup.
- Memastikan tidak ada directive build-only `@tailwind`, `@apply`, `@layer`, `@theme`, atau `@utility` di blok CSS; seluruh isi berhasil diparse oleh PostCSS sebagai CSS standar.
- Memperbarui komentar sumber agar jelas bahwa stylesheet inline adalah CSS aplikasi native dan CDN hanya menyediakan utility classes.
- Menambahkan tes regresi `test_application_styles_are_native_css_and_not_dependent_on_tailwind_cdn` pada `tests/Feature/UiShellTest.php`. Tes meminta halaman Shift dan memastikan HTML memakai `<style>`, tidak memakai `text/tailwindcss`, memuat selector layout utama, dan tetap memuat CDN untuk utility classes.
- Verifikasi: parser PostCSS valid dengan 1.838 selectors; Vite build berhasil; Blade cache berhasil; PHP lint berhasil; HTTP login 200 dengan native style dan tanpa CSS lokal; UiShellTest **6 passed / 62 assertions**; suite penuh **186 passed / 1.708 assertions**; `git diff --check` exit 0.
- Batas verifikasi: belum dilakukan screenshot visual manual seluruh rute; perbaikan menghilangkan ketergantungan parsing CSS pada CDN sebagai akar masalah styling yang hilang.

## Perbaikan form filter laporan dan pencarian pelanggan (7 Desember 2026)
- Screenshot memperlihatkan label/filter tanggal/lokasi tidak sejajar dan panel "Periode & cakupan laporan" seperti kontainer bertumpuk. Akar masalah: kelas `report-filter` dan `module-search` digunakan pada elemen `<form>`, tetapi stylesheet juga memperlakukan kelas-kelas tersebut sebagai glass card (position/background/border/shadow/padding/pseudo sheen). Form akhirnya terlihat seperti panel kedua di dalam kartu.
- Mengganti kelas Blade form laporan menjadi `report-filter-form`; panel luarnya tetap `card report-filter-panel`. Header memakai `report-filter-heading` agar bisa diberi style strip kaca dengan radius, padding, dan divider khusus.
- Mengganti kelas form pencarian pelanggan menjadi `module-search-form` sehingga tidak lagi menerima surface-card styles.
- Menambahkan grid filter laporan desktop: dua kolom tanggal, satu kolom lokasi/cabang, satu tombol. Semua input tanggal, select cabang, chip lokasi, dan tombol memakai tinggi 44px serta label baseline yang konsisten. Pada <=1024px menjadi 2 kolom; pada <=600px menjadi 1 kolom.
- Panel laporan sekarang satu kontainer kaca; heading sebagai top strip transparan; form menjadi transparan (tanpa border, shadow, atau pseudo sheen tambahan); tombol ekspor berada di area download terpisah dengan garis divider.
- Form pencarian pelanggan disusun sebagai input + tombol sejajar tanpa surface-card kedua, lalu menjadi satu kolom pada layar kecil.
- Menambahkan tes regresi `test_report_and_customer_filters_use_dedicated_form_layouts` ke UiShellTest.
- Verifikasi: native CSS parse valid dengan **1.867 selector**; Blade view clear/cache lulus; PHP lint tes lulus; UiShellTest **7 passed / 70 assertions**; Vite build sukses; full test suite **187 passed / 1.716 assertions**; git diff --check exit 0.
- Batas verifikasi: screenshot browser aktual setelah perubahan belum diambil; validasi tampilan didasarkan pada screenshot pengguna, markup Blade, cascade CSS, dan tes HTML/feature.

## Upgrade menyeluruh halaman Laundryku + komponen QRIS/Rekonsiliasi (7 Desember 2026)
- Menambahkan lapisan akhir sistem desain halaman pada `resources/views/components/layout/styles.blade.php`: page-heading glass konsisten, ritme layout, section-header, konteks lokasi, kartu, forms, controls, buttons, tables, notices, KPI, empty state, pagination, dan breakpoint desktop/tablet/mobile.
- Menyelesaikan kelas view yang sebelumnya tidak memiliki aturan visual khusus: `full-width`, `filter-actions`, `cell-subtitle`, `order-line`, `service-row-grid`, `order-identity`, `order-preview-head`, `order-timeline`, `order-total`, `pagination-pages`, `setup-field-pair`, `sidebar-navigation-minimal`, dan komponen inventaris/profil.
- Halaman Rekonsiliasi: mengganti judul dan konteks cabang yang sebelumnya tampil terpisah menjadi satu hero glass dengan eyebrow, judul/subjudul, dan chip lokasi horizontal. Kartu keputusan, fakta pembayaran, panduan, filter, dan riwayat sekarang memiliki susunan yang konsisten.
- Halaman QRIS: membangun ulang markup presentasi tanpa mengubah endpoint/validasi: header pembayaran digital, preview/status QRIS, empty state ketika gambar belum ada, upload panel, custom file selector, helper text, dan tombol aksi. Tetap menggunakan input `qris_image`, route `owner.qris.update`, dan metode PATCH.
- Melengkapi desain halaman pesanan/detail/timeline, komposer layanan, stok, profil, setup akun, daftar, pagination, serta kontrol form agar tidak tampak seperti HTML browser mentah.
- Menambah tes regresi `test_reconciliation_and_qris_pages_use_composed_page_components` pada `tests/Feature/UiShellTest.php`.
- Verifikasi: native CSS valid, **2.120 selector**; PHP lint untuk QRIS, Rekonsiliasi, dan UiShellTest lulus; Blade clear/cache lulus; Vite build sukses; suite penuh **188 passed / 1.726 assertions**; proses berakhir exit code 0 termasuk `git diff --check`.
- Batas verifikasi: belum mengambil screenshot browser aktual sesudah update; tampilan harus diperiksa lagi di browser pada resolusi desktop dan mobile.

## Fix desktop sidebar icon-only (7 Desember 2026)
- Screenshot terbaru memperlihatkan sidebar hanya selebar 92px dengan ikon tanpa label. Penyebabnya bukan kehilangan markup: stylesheet sebelumnya secara eksplisit menetapkan `.app-shell` menjadi 76px dan menyembunyikan brand/menu labels, lalu hanya mengembalikannya pada `:hover` atau `:focus-within`.
- Menambahkan aturan final desktop di akhir `styles.blade.php`: grid workspace mengikuti `--sidebar-active-width` (224px expanded, 76px collapsed); sidebar desktop menggunakan lebar penuh di kolomnya, label branding, label menu, judul kelompok dan chevron tampil permanen, item menu memakai lebar penuh, submenu tampil ketika `details[open]`.
- Menghapus keadaan collapsed yang tersimpan dari localStorage saat halaman dimuat melalui `head.blade.php`. Dengan demikian default selalu expanded; pengguna masih dapat ciutkan sementara melalui tombol brand. Breakpoint <=1024px tetap menggunakan navigasi drawer mobile.
- Menambahkan regression test `test_desktop_sidebar_defaults_to_expanded_and_keeps_menu_labels_visible` di `UiShellTest.php`.
- Verifikasi: PostCSS native CSS valid (1.557 rule), PHP lint tes, Blade clear/cache, Vite build; UiShellTest **9 passed / 87 assertions**; full suite **189 passed / 1.733 assertions**, exit code 0; `git diff --check` sukses.
- Batas verifikasi: belum mengambil screenshot browser terbaru. Setelah update, hard reload untuk membuang CSS lama dari cache.

## Fix sumber lebar sidebar menjadi 76px (7 Desember 2026)
- Screenshot lanjutan masih memperlihatkan sidebar sekitar 76px dan teks menu terpotong. Akar sebenarnya ditemukan di blok tema "Spectra-inspired dashboard skin" pada `styles.blade.php`: deklarasi root kedua menetapkan `--sidebar-width:76px`, `--sidebar-width-collapsed:76px`, dan `--sidebar-active-width:76px`. Perubahan sebelumnya hanya mengatur selector akhir, tetapi tetap mewarisi nilai aktif 76px.
- Memperbaiki sumber variabel dalam blok tema itu: `--sidebar-width:224px`, `--sidebar-width-collapsed:76px`, `--sidebar-active-width:var(--sidebar-width)`. Grid desktop dan lebar elemen sidebar pada aturan final membaca satu variabel aktif ini.
- Mode ciut tetap 76px sebagai opsi tombol; desktop normal kembali 224px dan label brand/menu ditampilkan.
- Memperkuat regression test sidebar untuk memastikan tiga nilai variabel, grid-template-columns menggunakan `var(--sidebar-active-width)`, lebar elemen sidebar mengikuti kolom, dan label terlihat.
- Verifikasi: parser CSS native valid dan nilai variabel tema terkonfirmasi; Blade view clear/cache sukses; Vite build sukses; UiShellTest **9 passed / 92 assertions**; full suite **189 passed / 1.738 assertions**, exit code 0; `git diff --check` sukses.
- Batas verifikasi: headless screenshot rendering tidak berhasil dibuat pada sesi ini; validasi akhir berasal dari nilai CSS sumber, HTML yang dirender pada feature test, dan tes regresi. Hard refresh diperlukan untuk memastikan browser membuang CSS lama.

## Perbaikan field password login (7 Desember 2026)
- Screenshot login menunjukkan ikon mata di tengah input password. Akar masalah: selector `.guest-body .auth-card form button` memberi semua button di dalam form lebar 100%, min-height 46px, dan margin atas; selector tersebut juga mengenai tombol ikon `.password-toggle` di dalam field password.
- Mempersempit target tombol full-width menjadi tombol aksi langsung di dalam form: `.guest-body .auth-card form > .btn` dan `.guest-body .auth-card form > button:not(.icon-button)`.
- Mengunci wrapper password menjadi position relative/display block dan input menjadi full width dengan ruang kanan untuk ikon.
- Mengunci tombol mata ke posisi absolute pada sisi kanan, ukuran 34x34px, top 50%, right 9px, serta z-index di atas input. Tidak mengubah nama field, route login, validasi, atau JS toggle.
- Menambahkan tes regresi `test_login_password_toggle_stays_compact_at_the_right_of_its_input` pada UiShellTest untuk memastikan selector full-width tidak lagi menyasar tombol ikon.
- Verifikasi: CSS native parse valid; PHP lint test; Blade cache; UiShellTest **10 passed / 98 assertions**; Vite build sukses; full suite berjalan dan hasil akhir dicatat setelah proses selesai; `git diff --check`.

## Audit ritme section dan perataan seluruh halaman (7 Desember 2026)
- Audit dilakukan terhadap layout shell, stylesheet global 8.265 baris sebelum perubahan, dan seluruh keluarga halaman: dashboard, pelanggan, stok, pesanan (daftar/buat/detail), shift, pengeluaran, layanan, akun kasir, laporan, rekonsiliasi, audit, profil, QRIS, login/setup, serta landing page.
- Akar masalah: halaman yang tidak menggunakan `.module-stack` (khususnya Pesanan, Detail Pesanan, dan Shift) tidak memiliki satu mekanisme jarak antar-elemen tingkat halaman. Sebagian komponen juga menerima reset margin `section-spaced`, sehingga section yang berurutan dapat terlihat dempet.
- Menambahkan lapisan final terpusat pada `resources/views/components/layout/styles.blade.php`: ritme vertikal konsisten untuk seluruh konten halaman authenticated, margin header dinetralkan agar tidak terhitung ganda, jarak antar-stack/grid ditingkatkan, dan kolom memakai `min-width:0` agar tidak mendorong layout.
- Menyamakan tinggi kartu dalam grid dua kolom (module split, module-two-column, detail, profil), merapikan gap KPI/Bento, dan membuat komposer Pesanan menjadi form + ringkasan berdampingan pada desktop serta bertumpuk di bawah 1.180px.
- Menambahkan regression test `test_authenticated_pages_share_consistent_section_spacing_and_grid_alignment` pada `tests/Feature/UiShellTest.php`, mencakup 15 route utama.
- Backup sebelum perubahan disimpan di `storage/app/ui-backups/2026-12-07/layout-spacing-audit-before/` untuk stylesheet, tes, PROGRESS, dan CHANGELOG.
- Verifikasi berhasil: PHP lint tes; Blade view clear/cache; CSS native diparse PostCSS (1.523 top-level rules dan 1.595 selector); seluruh 15 nama route terdaftar; Vite 7.3.7 build sukses (62 modul).
- Full test suite belum dapat diselesaikan: `phpunit.xml` mengarah ke `laundryku_testing`, tetapi MySQL/MariaDB pada `127.0.0.1:3306` tidak aktif/tidak memiliki listener saat eksekusi. Proses pengujian milik sesi ini dihentikan setelah terkonfirmasi menunggu koneksi; tidak ada migrasi atau perubahan database yang dijalankan.
- Screenshot browser aktual setelah perubahan belum dapat diambil karena harness UIUX membutuhkan layanan database dan akun fixture sintetis. Jangan memakai akun/data pelanggan nyata untuk pemeriksaan ini.
- Catatan Git: root Git terdeteksi di `D:/` dan berisi banyak item drive yang tidak dilacak, bukan root proyek. Branch terpisah tidak dibuat agar tidak memengaruhi data lain di drive.
- Langkah berikutnya: aktifkan layanan MariaDB lokal, jalankan ulang `php artisan test --compact`, lalu ambil screenshot 1280/768/375px dengan fixture sintetis pada database `laundryku_testing`.

## Follow-up audit: baseline field form dan baris layanan (8 Desember 2026)
- Screenshot form stok menunjukkan label/field tidak sejajar. Akar masalah ditemukan pada sumber CSS `.app-body .main .module-form-grid, .app-body .main .form-row` yang sebelumnya memakai `align-items:end`: tinggi field dengan helper text membuat field tetangga terdorong ke bawah.
- Mengubah aturan sumber grid menjadi `align-items:start`, memastikan wrapper field/label dimulai dari atas, dan menormalkan tinggi minimum label. Tidak menggunakan `overflow:hidden` atau margin global untuk menutupi masalah.
- Pola sama ditemukan di `.service-row-grid` pada komposer pesanan (field jumlah memiliki helper text sedangkan dropdown dan tombol hapus sejajar ke bawah). Grid sekarang start-aligned; tombol hapus mengikuti baris input di desktop dan kembali normal saat stacked/mobile.
- Perbaikan berlaku untuk seluruh pemakaian ulang grid: tambah stok, tambah/edit layanan, filter/keputusan rekonsiliasi, setup berpasangan yang memakai kelas form-row, serta baris layanan pada pesanan. Form filter/pencarian yang masih memakai `align-items:end` tidak diubah karena kontrolnya sengaja diratakan ke baseline tombol dan tidak memiliki helper text yang mengubah tinggi field.
- Menghapus lapisan duplikat `FIELD GRID BASELINE FIX` di ujung stylesheet setelah memindahkan perbaikannya ke aturan sumber. Grid form sekarang berperilaku benar tanpa `!important`.
- Regression test ditambahkan/diperbarui: `test_form_fields_with_hints_keep_their_labels_and_controls_on_the_same_baseline`; test spacing 15 route yang ditambahkan pada audit sebelumnya tetap termasuk suite.
- Verifikasi: CSS native PostCSS valid (**1.530 top-level rules, 1.600 rules total termasuk nested, 2.242 selector entries**); PHP lint; Blade `view:clear` dan `view:cache`; Vite build berhasil (62 modul); Chrome headless merender fixture komponen form pada desktop/mobile; Chrome DevTools Protocol mengukur viewport **360, 390, 768, 1280px**, seluruhnya root/body scroll width sama dengan viewport dan **0 elemen overflow**.
- Suite Laravel penuh: `php artisan test --compact` — **192 passed, 1.815 assertions**, exit code 0 (128,78 detik). PHPUnit dipaksa memakai database `laundryku_testing`; database `.env` bernama `laundry` tidak digunakan oleh suite.
- Batas visual: pengujian browser terakhir menggunakan fixture HTML sintetis yang memakai stylesheet dan markup komponen aplikasi; belum mengambil screenshot live setiap route dengan data usaha sebenarnya. Tidak mengubah endpoint, validasi, query, skema, atau alur bisnis.

## Follow-up visual spacing audit: heading kartu dan form (8 Desember 2026)
- Screenshot "Catat pengeluaran" menunjukkan heading kartu terlalu dekat dengan label pertama. Akar masalah: halaman memakai `<h2>` mentah sebagai anak pertama kartu, bukan komponen `x-ui.section-header`; aturan jarak `.section-header` tidak pernah diterapkan.
- Audit seluruh 28 file Blade di `resources/views`: ditemukan 6 heading kartu tanpa komponen bersama pada 3 file: `expenses/index.blade.php` (Catat pengeluaran), `owner/cashiers.blade.php` (Tambah kasir), dan 4 panel `reports/operational.blade.php` (Pesanan terlambat, Stok menipis saat ini, Riwayat shift kasir, Aktivitas stok pada periode).
- Keenam judul diubah ke `x-ui.section-header`, menggunakan margin bawah komponen 15–16px sebelum form/tabel. Ditambahkan fallback CSS `.card > h2:first-child` / `.card > h3:first-child` agar judul mentah yang mungkin ditambahkan di masa depan tetap memiliki ruang bawah.
- Grid halaman tetap memakai ritme bersama: page header → konten dengan jarak 16–22px; tumpukan section 18–22px; split panels 18–22px; section header 15–16px; form controls dipisahkan 15px. Tidak mengubah fungsi, endpoint, validasi, query, atau skema database.
- Pemeriksaan markup: **0 raw card headings** ditemukan setelah perubahan pada 28 file Blade.
- Browser headless merender fixture dari stylesheet aplikasi untuk halaman Pengeluaran: desktop 1440px dan mobile 390px. Jarak judul ke kategori jelas; mobile mengubah panel menjadi satu kolom. Pengukuran overflow 360/390/768/1280px pada fixture sebelumnya tetap nol.
- Validasi: PostCSS parsing valid (1.532 top-level nodes, 2.244 selector entries); PHP lint; Blade view clear/cache; Vite 7.3.7 build sukses (62 modules); tes khusus heading 1 passed / 16 assertions; Laravel test suite penuh **193 passed / 1.831 assertions**, exit code 0 (46,56 detik).
- Backup sebelum putaran ini: `storage/app/ui-backups/2026-12-08/layout-audit-before/`.

## Grafik Tren Pendapatan: kurva halus (8 Desember 2026)
- Grafik sebelumnya memakai SVG `<polyline>`, sehingga semua titik pendapatan harian disambungkan dengan garis lurus. Diganti menjadi rangkaian cubic Bézier (`<path>`) dengan handle horizontal 36% dari jarak antartitik. Kurva menjadi lembut di setiap titik dan tidak overshoot nilai data.
- Area isi gradasi kini memakai path tertutup yang mengikuti kurva yang sama (bukan polygon bersudut). Stroke dibuat sedikit lebih tegas dengan ujung round.
- Saat render preview ditemukan offset lama: SVG menyimpan padding sumbu X di dalam viewBox sementara marker HTML memakai lebar plot tanpa padding. ViewBox diperbaiki menjadi `{{ $padL }} 0 {{ $plotW }} {{ $hgt }}`, sehingga awal/akhir kurva, marker, dan label hari berada pada posisi yang sama.
- Nilai revenue, skala sumbu Y, tanggal, marker, tooltip, dan agregasi data tidak diubah.
- Berkas diubah: `resources/views/dashboard/index.blade.php`, tes regresi ditambah pada `tests/Feature/UiShellTest.php`.
- Backup sebelum perubahan: `storage/app/ui-backups/2026-12-08/chart-smoothing-before/`.
- Verifikasi: PHP lint untuk Blade/test; Blade view clear/cache; Vite 7.3.7 build sukses (62 modules); render preview SVG desktop dan mobile; tes grafik khusus **1 passed / 8 assertions**; Laravel suite penuh final **194 passed / 1.839 assertions**, exit code 0 (90,17 detik).

## Premium chart polish — Dashboard Tren Pendapatan (8 Desember 2026)
- Menaikkan plot SVG dari 132px ke 168px, menambah ruang bawah sumbu, menyesuaikan padding plot (padL 46, padR 12, padT 18, padB 22), dan memperpanjang viewBox menjadi 46 0 462 168.
- Memperhalus tampilan: garis Bézier 3.2px dengan drop-shadow ringan, grid putus-putus yang lembut, gradient area yang lebih terbaca, marker lebih jelas dengan halo dan hit area lebih besar, label sumbu/hari lebih tegas, serta chip ringkasan nilai tertinggi.
- Menjaga area chart mengikuti kurva yang sama dengan garis. Data, agregasi pendapatan, skala, urutan hari, dan titik marker tetap berasal dari revenueHistory asli; tidak ada data sintetis atau perubahan nominal.
- Memperbaiki tooltip: sebelumnya mencoba mengambil cx/cy dari .chart-dot (elemen HTML, bukan SVG circle). Sekarang tooltip mengukur bounding box marker HTML relatif ke .chart-plot, membatasi posisinya agar tetap di dalam plot, dan memilih posisi atas/bawah sesuai ruang yang tersedia.
- Mengunci lebar kartu, area, plot, SVG, layer marker, dan label agar SVG intrinsic width tidak memperlebar Bento grid mobile. Uji pada viewport 390px menunjukkan semua tujuh titik/hari tampil dan scrollWidth halaman sama dengan viewport.
- Menghapus selector CSS lama yang masih menarget polyline/polygon setelah chart menggunakan path.
- File yang diubah: `resources/views/dashboard/index.blade.php`, `resources/views/components/layout/styles.blade.php`, `resources/js/app.js`, `tests/Feature/UiShellTest.php`.
- Backup sebelum putaran ini: `storage/app/ui-backups/2026-12-08/chart-premium-before/`.
- Visual QA browser: screenshot fixture dengan data sejenis screenshot pengguna (enam hari nol, satu hari Rp10.000) pada viewport 1440px dan 390px. Seluruh tujuh marker dan label terlihat; tidak ada horizontal overflow.
- Validasi final: PHP lint, JS `node --check`, CSS PostCSS (1.620 rules), Blade view clear/cache, Vite 7.3.7 build sukses (62 modul), regression test chart termasuk path Bézier, viewBox, dan tooltip DOM anchoring; Laravel suite penuh **194 passed / 1.844 assertions**, exit code 0 (101,58 detik).

## Global page upgrade + full motion system (8 Desember 2026)
- Audit seluruh `resources/views`: **28 file Blade halaman/partial tingkat halaman** dan **305 kelas CSS unik** ditemukan. Motion diarahkan ke komponen bersama agar berlaku konsisten, tanpa mengubah route, validasi, query, skema, atau logika transaksi.
- Memperluas IntersectionObserver scroll-reveal/stagger ke panel profil, hero/kartu rekonsiliasi, riwayat pembayaran, form pembayaran, timeline pesanan, panel pelanggan, pengaturan/preview QRIS, empty state, pagination, KPI grid, detail grid, stock/payment grid, dan elemen guest/auth.
- Stagger memakai jeda dasar 46ms, maksimal 6 posisi, dan menghormati `--motion-child-delay`. Setelah animasi `laundry-content-enter` selesai, elemen dipindah dari state `visible` ke `settled` agar animation-fill tidak mengunci transform hover/focus.
- Menambahkan progressive cross-document View Transitions (`@view-transition navigation:auto`), transisi accordion/submenu, profile popover, pemilih cabang, form focus, tombol press, status badge, empty-state icon, dan panel khusus; modal, drawer, indikator navigasi, chart draw, hover kartu, dan animasi shell tetap memakai motion system bersama.
- Mempertahankan `prefers-reduced-motion: reduce`: transisi route, reveal, hover/press, form focus, dan motion tambahan dinonaktifkan/diringankan. Tidak ada loop dekoratif yang berjalan terus-menerus.
- Perbaikan kompatibilitas tes: selector CSS untuk submenu cabang dibuat generik di dalam profile menu agar nama komponen owner-only tidak ikut muncul sebagai teks stylesheet pada HTML kasir.
- Render browser nyata dashboard diperiksa pada **1440px** dan **390px**; shell, hero, statistik, form, tabel, dan layout mobile tetap tampil. Pemeriksaan sebelumnya memastikan tujuh titik grafik tidak melebar keluar viewport.
- Berkas diubah: `resources/js/app.js`, `resources/views/components/layout/styles.blade.php`, `tests/Feature/UiShellTest.php`.
- Backup sebelum upgrade: `storage/app/ui-backups/2026-12-08/full-motion-upgrade-before/`.
- Validasi final: PHP lint; JS `node --check`; CSS PostCSS **1.716 rules valid**; Blade view clear/cache; Vite 7.3.7 production build berhasil (**62 modules**); tes khusus motion **1 passed / 19 assertions**; tes kasir terisolasi **1 passed / 4 assertions**; Laravel suite penuh **196 passed / 1.880 assertions**, exit code 0 (98,41 detik).
