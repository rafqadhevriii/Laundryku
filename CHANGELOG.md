# Catatan perubahan Laundryku

## 2026-11-10 (lingkungan Black Box manual)
- Menambahkan launcher restricted setup/advanced/status/serve untuk APP_ENV blackbox dan database literal laundryku_blackbox. Menolak DB utama/PHPUnit, URL/read-write override, akun root/global/schema lain/role/grant option; memverifikasi nama DB aktual dan grants sebelum operasi.
- Memisahkan konfigurasi .env.blackbox, APP_KEY lokal, storage/cache/session/cookie/log/view/bukti. Menambahkan ignore kredensial/bukti lokal; konfigurasi utama dan phpunit tidak diubah.
- Setup hanya schema kosong, migrasi forward dan fixture transaksi; advisory lock, tanpa wipe/reset/rollback otomatis, menolak rerun. Advanced append-only menambah fixture historis/retry/overlap/asing tanpa menimpa data.
- Profil awal1Pemilik/2cabang/2Kasir, pelanggan/layanan/stok/pesanan/shift sintetis, cashA40000/expected140000 dan minimum2kg/tarif8000. Password akun dipilih lokal, tidak dicetak/dikomit.
- Memperbarui panduan manual dan prasyarat rencana tes; docs/blackbox berisi setup, akun, urutan52, templateCSV52status Belum diuji manual, format screenshot dan hasil otomatis terpisah. Tidak mengisi Lulus/Gagal manual.
- **98 tes lulus / 1.120 assertion** di laundryku_testing; setup nyata database manual, penolakan konfigurasi/rerun, isolasi terhadap PHPUnit, grants engine pada canary sintetis, advanced serta login/cookie/cabang browser diverifikasi. view:cache/diff --check lulus.
- Tidak mengakses/mengubah data utama, controller, route, aturan bisnis/perhitungan, migration atau seeder umum. Schema manual kosong diinisialisasi secara khusus; belum UAT/hasil manual/printer/stress multiproses. PR terpisah tanpa merge otomatis.

## 2026-11-10 (penyempurnaan sebelum Black Box)
- Menampilkan minimum berat layanan kg di pilihan dan ringkasan form pesanan, termasuk pesan non-blocking di bawah minimum. Tagihan tetap berat asli; minimum charge, quantity asli dan validasi backend tidak berubah. Unit item tetap bulat tanpa minimum kg.
- Menampilkan tunai lunas terhubung, jumlah pembayaran dan saldo seharusnya saat ini untuk shift open; diberi label sementara, muat ulang diperlukan dan selisih belum dihitung. Kasir hanya melihat shift sendiri; Pemilik mengikuti konteks cabang aktif.
- Mengekstrak query paid cash linked dan historis unreviewed ke helper CashShift untuk display/close. Predicate, lock, transaksi, rumus akhir dan audit penutupan tetap; shift final tidak dihitung ulang. Historis tanpa shift memberi peringatan, tidak diatribusikan otomatis atau dimasukkan; digital/pending/rejected/shift lain dikecualikan.
- Snapshot pesanan/nota lama tidak diubah. Minimum historis tidak tersedia sehingga tidak diganti dengan konfigurasi layanan terkini. Tidak mengubah database utama/schema/migration/seeder atau menjalankan migrasi manual.
- Menambahkan 8 tes PreBlackboxRefinementsTest, memperbarui assertion tampilan shift lama, BB-41–BB-52 (belum diuji manual), PROGRESS dan docs/pre-blackbox dengan 4 screenshot sintetis desktop/mobile, hasil mesin dan skrip.
- Hasil: **82 tes lulus / 809 assertion**, laundryku_testing; npm ci/build, view:cache dan diff --check lulus. Browser/axe pada 8 kondisi tanpa pelanggaran/overflow/error JS; total aktual4000/mixed34000 dan ringkasan140000 terverifikasi. UAT manual/perangkat fisik/konkurensi masih belum dilakukan. PR terpisah, tanpa merge otomatis.

## 2026-11-10 (UI/UX Tahap C)
- Merapikan pelanggan, stok bahan, pengeluaran, layanan/harga, akun Kasir, laporan pendapatan/operasional, rekonsiliasi dan riwayat aktivitas memakai identitas A, komponen B dan konteks cabang aktif.
- Menambahkan form-control/data-table/report-filter/workspace-context, badge teks stok/persetujuan/aktif/rekonsiliasi, ikon plus/cari/unduh/tag orisinal; CSS/JS lokal Vite. Pagination mempertahankan query dan memakai renderer B.
- Form memiliki label, bantuan/error terasosiasi, old input, aksi responsif dan empty state. Password tidak direpopulasi; input mutasi/rekonsiliasi hanya kembali pada form sasaran melalui marker UI yang diabaikan controller.
- Stok memakai kartu jumlah/satuan/status, ringkasan menipis berlabel khusus halaman tampil dan disclosure mutasi. Koreksi tetap memerlukan persetujuan Pemilik; review dan keputusan rekonsiliasi memakai konfirmasi cancel/accept.
- Laporan memakai periode/cabang, KPI nyata dan ekspor endpoint lama; tidak membuat chart/data/tren baru. Audit menampilkan JSON escaped dalam details. Semua Cabang/gate pembuatan dan administrasi business-wide tetap konsisten.
- Hasil: npm ci/build, view:cache, diff --check lulus; **74 tes / 740 assertion** pada laundryku_testing. Chromium: 73 kondisi responsif/peran/kosong/terisi/error, 58 audit axe tanpa pelanggaran, nol overflow root/error JS. Alur validasi, konfirmasi tepat satu POST, histori dan ekspor diuji. Overflow audit mobile sudah diperbaiki.
- Bukti: docs/uiux/stage-c (42 screenshot sebelum/sesudah desktop/mobile, hasil mesin dan skrip). Lima StageCPresentationTest ditambahkan. PROGRESS diperbarui.
- Controller/route/otorisasi/validasi/rumus/model/database/migration/seeder/nota thermal tidak diubah; DB utama tidak diakses dan migrasi manual tidak dijalankan. Batasan: belum UAT/pembaca layar/perangkat fisik; axe bukan sertifikasi aplikasi. PR terpisah, tanpa merge otomatis.

## 2026-11-09 (konteks cabang aktif)
- Menambahkan pengalih cabang Pemilik di header desktop/mobile, mode Semua Cabang dan identitas penugasan Kasir yang read-only.
- Menambahkan resolver/middleware konteks terpusat, namespace sesi akun/usaha, reset autentikasi, validasi ulang cabang aktif, CSRF dan redirect GET aman. Sesi stale menggagalkan POST mutasi; GET kembali ke agregat dengan peringatan.
- Menghapus dropdown cabang dalam form pesanan, menurunkan branch_id dari server, membatasi pelanggan, dan membersihkan input lama saat beralih cabang. Pembuatan pelanggan/stok/pengeluaran mengikuti konteks yang sama; histori tidak dipindahkan cabangnya.
- Menerapkan scope pada dashboard, pesanan/pembayaran/nota, pelanggan, persediaan/koreksi, pengeluaran, shift, rekonsiliasi dan laporan/ekspor; mempertahankan agregat Semua Cabang/filter laporan lama. Filter cabang URL bertentangan ditolak.
- Menambahkan 11 tes konteks multi-cabang: request/sesi manipulatif, stale/asing/nonaktif, akun bergantian, scope dan pembuatan, laporan serta snapshot pembayaran/shift. Seluruh **69 tes lulus / 671 assertion** di laundryku_testing; build Vite, view:cache dan diff --check lulus.
- Bukti di `docs/branch-context`: 10 screenshot desktop/mobile, hasil browser/axe dan skrip reproduksi. Keyboard, CSRF, navigasi serta pemisahan Kasir berhasil; nol temuan axe pada tampilan teruji, nol overflow/error JS. Bukan sertifikasi aksesibilitas menyeluruh.
- Tidak mengubah database utama, migration, model, atau rumus keuangan; tidak menjalankan migrasi manual. Administrasi usaha tetap business-wide dan sesi beberapa tab berbagi pilihan. PR terpisah, tidak merge otomatis.

## 2026-11-09 (UI/UX Tahap B)
- Mendesain dashboard Pemilik/Kasir dengan KPI dari data controller, konteks periode/cabang, CTA nyata, prioritas pekerjaan dan empty state. Tidak membuat angka/grafik dekoratif.
- Mendesain daftar pesanan: pencarian/status GET tetap, badge teks, tabel desktop/kartu mobile, jumlah hasil dan pagination yang menjaga query.
- Mengelompokkan form tambah pesanan, mengasosiasikan label/error, menjaga old input termasuk indeks layanan berlubang, serta menambah/hapus hingga 20 baris. Ringkasan tarif/jumlah/durasi tanpa kalkulasi uang klien; harga/total/estimasi resmi tetap dari server.
- Menambahkan timeline berbasis status, rincian snapshot, nota 58/80mm, pembayaran/riwayat percobaan, aksi sesuai state/peran, dan dialog konfirmasi transaksi/pickup/tutup-review shift. Nilai shift memakai hasil tersimpan tanpa query/agregasi keuangan baru di view.
- Komponen baru: ui/kpi, status-badge, empty-state, section-header, form-feedback, field-error, select, pagination, confirm-dialog dan orders/service-row; partial pembayaran, CSS terpusat, JS order-composer/confirm-actions lokal.
- File terkait: views dashboard/orders/shifts, layouts/app, komponen/partial tersebut, resources/css/app.css, resources/js/app.js dan dua modul JS, StageBPresentationTest, PROGRESS dan docs/uiux/stage-b (32 screenshot, laporan, hasil mesin).
- Hasil sebenarnya: npm ci/build berhasil; php artisan test **58 lulus / 517 assertions**; view:cache dan diff --check berhasil. Playwright memeriksa 14 kelompok alur dan 39 kombinasi peran/lebar layar (termasuk pagination) tanpa overflow root. axe pada 21 keadaan: 0 pelanggaran; tidak ada error JS. Bukti dan keterbatasan pada laporan Tahap B.
- Controller/route/model/middleware/validasi/database/migration/seeder/aturan bisnis tidak diubah; database utama tidak diakses. Minimum berat yang belum diterapkan dan rincian kas masuk yang belum disediakan controller dicatat untuk PR terpisah, tanpa mengarang data atau menambah aturan di UI.
- Belum menguji pembaca layar/pengguna/perangkat lain/printer fisik/konkurensi multiproses. Tahap C dan tindak lanjut data tetap terpisah. PR baru, jangan merge otomatis.

## 2026-11-09 (UI/UX Tahap A)
- Menambahkan identitas SVG orisinal Laundryku (logo terang/gelap, mark, favicon) dan set ikon inline orisinal, tanpa CDN/font/aset pihak ketiga untuk fungsi inti.
- Memindahkan CSS layout ke tokens navy/teal/putih dan tipografi lokal melalui Vite. Menambahkan package-lock.json untuk npm ci; aset produksi dihasilkan pada public/build sesuai .gitignore.
- Membangun komponen Blade head/brand/icon/button/alert/field/nav-item/sidebar/topbar serta layout guest. Sidebar berkelompok per peran, indikator aktif aksesibel, konteks usaha/cabang, dan logout menggunakan route/CSRF yang sama.
- Sidebar mobile mendukung keyboard, focus trap, Escape/backdrop/tombol tutup, fokus kembali, aria-expanded, dan fallback tanpa JS. Transisi 160ms mendukung reduced motion.
- Menata ulang login/setup dengan label/error terasosiasi, old input nonrahasia, bantuan kontekstual, toggle password dan feedback submit. Menambahkan area scroll tabel berlabel serta pembungkusan tombol filter tanpa mengubah isi atau aksinya.
- File terkait: public/brand dan favicon.svg, resources/css/app.css, resources/js/app.js, components Blade, layouts app/guest, auth login/setup, package-lock.json, UiShellTest, PROGRESS.md dan docs/uiux/stage-a (laporan/34 screenshot/hasil browser).
- Hasil sebenarnya: npm run build berhasil; php artisan test **51 lulus / 456 assertions** pada laundryku_testing; view:cache dan diff --check berhasil. Playwright/Chromium memverifikasi drawer, keyboard, reduced motion, no-JS dan validasi. Tidak ada overflow root pada 39 kombinasi URL/lebar. axe tidak menemukan pelanggaran pada layar Tahap A yang diperiksa; detail dan batas cakupan pada laporan desain.
- Controller, route, validasi server, hak akses, kalkulasi, schema/migration, seeder, dan nota standalone tidak diubah. Database utama tidak diakses/diubah; fixture screenshot hanya di database pengujian.
- Belum melakukan uji manual pengguna/pembaca layar/perangkat lain/printer fisik. Tahap B/C dan audit aksesibilitas menyeluruh tetap pekerjaan berikutnya. PR terpisah, jangan merge otomatis.

## 2026-11-09 (rekonsiliasi historis dan retry digital)
- Menambahkan halaman khusus Pemilik untuk pembayaran tunai historis: filter cabang/tanggal/nomor, pengaitan eksplisit ke shift terbuka yang sesuai, pengecualian belum teralokasi dengan alasan wajib, ringkasan, dan laporan keputusan.
- Setiap keputusan direkam dengan aktor/waktu/alasan/status sebelum-sesudah/shift tujuan. Pengaitan ganda dan pengaitan ke shift final ditolak; saldo final tidak dihitung ulang. Pengecualian ditinjau tidak lagi memblokir penutupan dan tetap tidak masuk kas shift. Pendapatan tetap menghitung pembayaran lunas sekali.
- Mengizinkan retry rejected oleh Kasir dalam cabangnya dan Pemilik dalam usahanya. Sesuai spesifikasi, hanya transfer/QRIS, selalu pending, nominal dari total pesanan; konfirmasi ulang Pemilik tetap wajib. Endpoint lama juga menerapkan aturan ini, termasuk menolak penggantian rejected menjadi tunai.
- Menambahkan riwayat payment_attempts untuk menjaga referensi, catatan awal, alasan penolakan, aktor dan waktu setiap percobaan. Snapshot pembayaran lama dibuat saat ditindaklanjuti tanpa menebak riwayat yang sudah tidak tersedia. Tampilan pesanan mempertahankan alasan penolakan dan riwayat setelah retry.
- Migrasi tambahan hanya disiapkan: kolom rekonsiliasi nullable dan tabel percobaan, tanpa backfill/perubahan/penghapusan data nyata. Tidak menjalankan migrasi manual atau mengakses database utama.
- File: controller PaymentReconciliation/Payment/CashShift/Order, model Payment/PaymentAttempt, migrasi 160000, routes, view payments/reconciliation dan orders/show/layout, PaymentReconciliationTest, DigitalPaymentRetryTest, CashPaymentShiftTest, PaymentFixtures, pengaman TestCase/phpunit, PROGRESS, AUDIT_PAYMENT_SHIFT, SPEC_RECONCILIATION_RETRY, dan BLACKBOX_TEST_PLAN.
- Hasil sebenarnya: **46 tes lulus, 401 assertions** pada laundryku_testing terisolasi (PHP 8.5.12/MariaDB 11), view:cache dan diff --check berhasil. Uji browser otomatis Playwright/Chromium berhasil untuk rekonsiliasi, validasi alasan, retry, riwayat, akses Kasir 403, dan konfirmasi ulang.
- Keterbatasan: belum diuji manual oleh pengguna/printer atau konkurensi multiproses; pengaitan/koreksi saldo shift final tidak tersedia. Lanjutkan review PR, pengujian pengguna, dan rencana penerapan; jangan merge otomatis.

## 2026-11-09 (perbaikan pembayaran tunai dan shift)
- Mengikat setiap pembayaran tunai baru ke satu `cash_shift_id`. Kasir harus memiliki shift aktif sendiri; Pemilik memilih shift aktif pada usaha/cabang pesanan.
- Penutupan menjumlah pembayaran berdasarkan ID shift, sehingga shift kasir tumpang tindih tidak menghitung uang yang sama. Penguncian baris shift menyelaraskan pembayaran dengan penutupan; perlindungan pembayaran ganda tetap berlaku.
- Migrasi tambahan menambah foreign key nullable tanpa mengubah/menghapus pembayaran historis atau menghitung ulang shift tertutup. Penutupan shift lama yang masih memiliki pembayaran tanpa kaitan ditolak untuk mencegah kekurangan perhitungan. Tidak menjalankan migrasi pada database utama.
- File: PaymentController, CashShiftController, OrderController, Payment, CashShift, orders/show.blade.php, migrasi add_cash_shift_id_to_payments_table, CashPaymentShiftTest, OperationalFlowTest, PROGRESS.md.
- Validasi sebenarnya: `php artisan test --compact` **29 lulus, 220 assertions** pada `laundryku_testing` terisolasi (PHP 8.5.12/MariaDB 11); `php artisan view:cache` dan `git diff --check` berhasil. Tes regresi terbukti gagal dengan perhitungan shift lama (148000 dibanding 124000 yang semestinya).
- Keterbatasan: belum diuji browser/printer atau konkurensi multiproses; data historis ambigu tidak dipasangkan otomatis. Pengeluaran belum diikat ke kas shift; keputusan pengajuan ulang digital oleh Kasir tidak diubah.
- Berikutnya: review PR, uji manual dua kasir/cabang dan skenario penerapan; tutup/review shift lama pada masa pemeliharaan sebelum migrasi. Detail penerapan dan rekonsiliasi ada di PROGRESS.md.

## 2026-11-09 (spesifikasi lanjutan)
- Menyusun SPEC_RECONCILIATION_RETRY.md untuk pekerjaan Codex berikutnya. Belum ada perubahan logika aplikasi.

## 2026-11-09 (audit lanjutan)
- Menjalankan tes otomatis: 20 lulus, 105 assertions.
- Menambahkan AUDIT_PAYMENT_SHIFT.md untuk mencatat risiko shift tumpang tindih dan pengajuan ulang pembayaran digital.
- Belum ada perubahan kode bisnis.

## 2026-11-09 (lanjutan)
- Menambahkan BLACKBOX_TEST_PLAN.md berisi 25 skenario pengujian manual dan format pencatatan hasil untuk TA.
- Memperbarui PROGRESS.md; pengujian manual belum dilakukan.

## 2026-11-09
- Menyiapkan panduan AGENTS.md dan PROGRESS.md untuk kerja bersama ChatGPT dan Codex.
- Menyiapkan repository Git lokal dan perlindungan file database lokal.
- Fitur sebelumnya: dashboard, laporan pendapatan PDF/Excel/CSV, laporan operasional Excel, pengujian otorisasi, cabang, pembayaran, shift, dan stok.

## Panduan pembaruan
Setiap pekerjaan Codex harus menambahkan tanggal, perubahan penting, file terkait, hasil pengujian, dan masalah yang belum selesai di sini.

## 2026-11-12 (penyelarasan visual halaman dalam)
- Menambahkan `resources/css/interior-unified.css` sebagai lapisan desain terakhir untuk menyatukan warna biru CoachPro, kartu, formulir, tombol, tabel, badge, ringkasan, stok, shift, profil, dan tampilan responsif pada halaman yang memakai layout aplikasi.
- Memuat stylesheet melalui `resources/views/components/layout/head.blade.php` dan input `vite.config.js`; nota cetak standalone dan halaman tamu tidak diubah.
- Perubahan hanya presentasi CSS. Tidak mengubah logika transaksi, database, route, controller atau otorisasi.
- `npm run build`, `php artisan view:cache`, dan `git diff --check` berhasil. Pemeriksaan visual manual seluruh halaman belum dilaksanakan; keseragaman piksel belum dapat diklaim.
- PHPUnit final pada perubahan ini: **106 tes lulus / 1.172 assertions**. Audit visual seluruh rute di browser tetap tindak lanjut.
- Lanjutan penyelarasan halaman operasional: heading dan identitas pesanan, grid shift, rekonsiliasi, laporan, detail audit, area scroll mobile, badge, status, dan panel profil disatukan melalui CSS bersama. Build/cache/diff check berhasil, audit visual browser lengkap belum dilakukan.
- Audit lanjutan halaman operasional dan responsif: penyesuaian elemen detil pesanan, rekonsiliasi, shift, tabel, stok, dan audit melalui stylesheet bersama; build/cache/diff check lulus; screenshot login mobile Black Box lokal. Audit visual seluruh halaman yang memerlukan sesi login belum selesai.
- Penyelarasan responsif tambahan untuk 1024/700/390px: konsistensi tombol dan formulir, tabel horizontal proporsional, grid KPI, kartu stok, dan page heading; build/cache/diff check berhasil.

## 2026-11-20 (pembayaran satu toko, branch `feat/payment-single-store`)
- Menambahkan foto bukti privat per percobaan transfer baru/retry (JPG/PNG/WebP, maksimum 2 MB, data gambar harus valid), tautan riwayat yang dibatasi usaha/cabang, catatan pemeriksaan dana masuk pada konfirmasi, serta audit. Scan QRIS atau unggahan foto tidak otomatis melunasi.
- Pemilik mengatur satu gambar QRIS privat untuk usaha, bukan per cabang. Nota thermal 58/80 mm menampilkan QRIS dan peringatan belum lunas hanya saat QRIS pending. Penggantian gambar dicatat dalam audit; kegagalan menyimpan tidak mengganti gambar lama.
- Kasir hanya dapat memutuskan pengajuan digital pending yang tercatat atas namanya pada cabang terkait; Kasir lain dalam cabang sama ditolak. Pemilik dapat memutuskan pengajuan dalam usahanya. Pembayaran tunai historis pending tidak ditolak melalui alur digital. Konfirmasi lunas selalu memerlukan pemeriksaan dana masuk nyata dan catatan verifikasi.
- Menambah dua berkas migrasi aditif untuk foto per percobaan dan path QRIS, serta pengujian fitur/regresi dan rencana manual BB-53 sampai BB-63. Database utama belum dimigrasikan; BB-01 sampai BB-63 dan cetak/scan printer fisik belum diuji manual.
- Ulasan ulang keamanan menemukan bahwa JPEG berheader dan berdimensi masih dapat lolos walau piksel terpotong. Pemeriksaan dua jalur unggah diperketat dengan decode serta penanda akhir/ukuran berkas; kasus JPEG terpotong dan hilang penanda akhir diuji. Simulasi retry transaksi menunjukkan nama berkas unggahan tetap pada path yang sama, tidak meninggalkan salinan kedua.
- JPEG dengan piksel terpotong lalu diberi penanda akhir baru ternyata masih diterima GD standar. Kedua jalur unggah kini memakai `imagecreatefromjpeg` dari berkas dengan peringatan decoder tidak diabaikan; uji JPEG biasa/progresif diterima dan JPEG terpotong ditolak. Kegagalan menghapus QRIS lama dicoba ulang dan dilaporkan kepada Pemilik/log, tidak membatalkan penggantian yang sudah tersimpan. Validasi ini bukan jaminan semua bentuk kerusakan gambar terdeteksi.
- Pembacaan JPEG dari berkas dengan `gd.jpeg_ignore_warning=0` menolak data entropy terpotong walau penanda akhir ditambahkan ulang; JPEG biasa dan progresif tetap diterima. PNG dan WebP kini juga didekode lewat berkas (`imagecreatefrompng`/`imagecreatefromwebp`), bukan dari byte string. Tes regresi mencakup PNG terpotong yang masih menyertakan IEND: pengajuan ditolak tanpa pembayaran atau percobaan baru. Pengaturan `gd.jpeg_ignore_warning` dipulihkan setelah pemeriksaan; bila mode ketat tidak dapat diaktifkan, unggahan ditolak.
- Pengujian pada MySQL `laundryku_testing` terpisah (port 33307): `php artisan test --compact` **164 lulus, 1.618 assertions** setelah penyelarasan akhir pemeriksaan GD. Build Vite, Blade cache, lint PHP dan `git diff --check` juga lulus pada verifikasi akhir. Lima perubahan lokal awal dijaga lewat backup; tiga berkas awal cocok checksum, dua dokumen status mempertahankan isi awal sebagai prefix. Tanpa commit/push, dependency baru, atau migrasi DB utama.

## 2026-11-20 (tindak lanjut audit ekspor dan batas nominal)
- Memperbaiki laporan pendapatan dan operasional XLSX: data teks dinamis disimpan sebagai string literal, sedangkan nominal tetap numerik. CSV pendapatan menandai teks yang diawali formula sebelum ditulis. Kolom dan isi data sumber tidak diubah. File: `app/Support/SpreadsheetText.php`, `ReportController.php`, `OperationalExportController.php`.
- Menghitung subtotal dan total pesanan dengan desimal eksak dan memvalidasi batas `DECIMAL(14,2)` sebelum penyimpanan. Perubahan terbatas pada `OrderController.php`, tanpa perubahan skema atau data historis.
- Menambah lima tes regresi pada `ReportExportTest`, `OperationalReportTest`, `OperationalFlowTest`; tes gagal pada perilaku lama dan lulus setelah perbaikan. Baseline 145 tes / 1.487 assertion; akhir **150 tes / 1.528 assertion** pada `laundryku_testing` disposable port 33347. Lint PHP, build Vite, cache Blade, dan diff check berhasil. Tidak mengubah database utama; tidak commit/push. Pengujian manual ekspor, nota pecahan, stok tertunda, QRIS fisik, dan BB-01–BB-63 masih diperlukan.

## 2026-11-20 (nota dua desimal)
- Nota thermal 58/80 mm menampilkan harga satuan, subtotal item, dan total dengan dua angka desimal. Kasus Rp1.234,50 sebelumnya tercetak sebagai Rp1.235; tes regresi `test_receipt_preserves_fractional_rupiah_on_both_paper_widths` membuktikan perilaku lama gagal dan perubahan baru lulus. File: `resources/views/orders/receipt.blade.php`, `tests/Feature/PreBlackboxRefinementsTest.php`.
- Pemeriksaan koneksi `laundryku_testing` port 33347 pada datadir scratch dilakukan sebelum tes. Suite akhir **151 lulus / 1.538 assertion**; cache Blade dan `git diff --check` lulus. Belum ada uji printer fisik, commit/push, atau migrasi database utama. Review independen masih berlangsung.

## 2026-11-20 (koreksi pengkodean CSV)
- Review independen menemukan bahwa escape bawaan `fputcsv` memungkinkan teks dengan backslash, tanda kutip, dan titik koma menjadi kolom tambahan berawalan formula pada parser RFC. Menambah tes regresi yang semula gagal (8 kolom, bukan 6), lalu mengosongkan parameter escape `fputcsv` pada header dan baris data di `ReportController.php` agar kutip di-escape menurut CSV. Tes terarah dan suite akhir **152 lulus / 1.542 assertion** di MySQL uji disposable port 33347; cache Blade dan diff check lulus. Review ulang koreksi masih berlangsung.
- Reviewer menyatakan batas `OrderController::store` tidak bermasalah dalam cakupan yang ditinjau, tetapi menandai risiko lanjutan saldo shift tunai besar yang melampaui `DECIMAL(14,2)`. Belum ada perubahan pada CashShiftController, database operasional, commit, atau push.

## 2026-11-23 (batas saldo shift tunai)
- Menambah tes regresi yang mula-mula gagal: penutupan shift dengan saldo di atas batas `DECIMAL(14,2)` memicu SQLSTATE[22003], dan pembayaran tunai diterima sekalipun membuat shift tak dapat ditutup. `CashShiftController` kini memvalidasi saldo dan menghitung selisih dengan desimal presisi; `PaymentController` memvalidasi proyeksi saldo sebelum mencatat pembayaran, di bawah lock shift. Tidak mengubah skema atau data utama.
- MySQL uji `laundryku_testing` dengan datadir scratch dan port 33347 diverifikasi sebelum tes: suite penuh **154 lulus / 1.555 assertion**; Blade cache, build Vite, lint controller, dan diff check lulus. Review independen terbaru menunggu hasil. Tidak ada commit/push atau migrasi operasional.

## 2026-11-23 (snapshot saldo dan rekonsiliasi historis)
- Review independen menemukan dua jalur batas shift belum tertutup: pembacaan `SUM` snapshot lama ketika pembayaran tunai bersaing dan pengaitan pembayaran tunai historis. Probe MySQL terisolasi membuktikan `SUM` biasa masih bernilai 0.00 sedangkan `SUM ... FOR UPDATE` bernilai 6.00 setelah transaksi lain commit. Agregat di `PaymentController` diperbarui menjadi locking read di bawah lock shift. Tes regresi rekonsiliasi gagal sebelum perbaikan, lalu lulus setelah `PaymentReconciliationController` memakai agregat terkunci dan validasi `BigDecimal` sebelum assignment/audit.
- Suite akhir pada database uji terverifikasi **155 lulus / 1.560 assertion**; Blade cache, lint PHP dan diff check lulus. Interleaving dua request pembayaran belum diuji end-to-end; reviewer independen lanjutan sedang bekerja. Tidak ada commit/push atau migrasi database utama.

## 2026-11-23 (pembacaan saldo saat penutupan)
- Menambah tes yang mula-mula gagal untuk membuktikan bahwa penutupan shift membaca `SUM(amount)` tunai dengan snapshot lama. Mengubah agregat di `CashShiftController::close` menjadi locking read sesudah lock shift. Tes terarah dan suite akhir **156 tes / 1.564 assertion** lulus di MySQL uji terisolasi; cache Blade, lint controller dan diff check lulus. Dua request HTTP pada dua server uji dengan sesi terpisah dikirim bersamaan untuk satu shift: satu diterima (HTTP 200), satu ditolak (HTTP 422); database berisi tepat satu pembayaran Rp6,00 dan saldo Rp999.999.999.996,00. Fixture dihapus setelah diverifikasi dan server uji dihentikan. Percobaan awal ini belum mengendalikan interleaving tepat pada lock. Tidak ada commit/push atau migrasi database utama.

## 2026-11-23 (dua request di belakang lock shift)
- Dalam pengujian HTTP terisolasi lanjutan, transaksi terpisah menahan lock shift sampai kedua request pembayaran pada dua server dan sesi berbeda telah memegang lock order masing-masing (2/2 terkonfirmasi). Setelah shift dilepas, hasilnya HTTP 200 dan 422; database berisi tepat satu pembayaran Rp6,00, saldo Rp999.999.999.996,00, shift masih terbuka. Fixture hanya sintetis, dihapus dan diverifikasi; server uji dihentikan. Ini uji urutan lock yang disengaja, bukan jaminan semua balapan.
- Reviewer lama mengamati `CashShiftController::close` masih memakai pembacaan snapshot pada versi sebelum perbaikan. Review independen terhadap versi terkini tidak menemukan cacat konkret pada jalur pembayaran tunai, rekonsiliasi, dan penutupan; tidak menjalankan tes DB maupun interleaving close-versus-assignment. Suite penuh kembali lulus **156 tes / 1.564 assertion** pada database scratch yang diverifikasi; cache Blade dan diff check lulus. Tidak ada perubahan database utama atau commit/push.

## 2026-11-23 (penutupan shift bersamaan rekonsiliasi)
- Harness HTTP sementara pada database uji terisolasi menahan shift dengan lock terpisah dan memulai dua request pada server/sesi berbeda. Pengaitan kas dahulu lalu penutupan: HTTP 200/200, saldo final 124000.00, selisih -24000.00, dua audit. Penutupan dahulu lalu pengaitan: HTTP 200/422, saldo final 100000.00, kas historis tetap tidak tertaut, satu audit. Kedua request belum selesai sebelum lock dilepas, tetapi urutan akuisisi lock setiap waiter tidak diukur. Fixture dihapus dan diverifikasi, kedua server uji dihentikan. Belum menjadi tes dalam repo; tidak mengubah kode produksi, database utama, atau melakukan commit/push.

## 2026-11-24 (regresi antrean lock shift)
- Menambahkan `tests/Concurrency/ShiftCloseAssignment.php`, `shift_close_assignment.py`, dan README sebagai harness HTTP/DB terisolasi yang dapat dijalankan ulang di luar PHPUnit. MySQL uji baru pada port 33348 dengan datadir scratch diverifikasi sebelum migrasi dan pengujian. Dua transaksi HTTP pada sesi/server berbeda dikonfirmasi sedang menunggu row lock `cash_shifts.PRIMARY` melalui `performance_schema.data_lock_waits` sebelum lock dilepas. Pengaitan dahulu: HTTP 200/200, saldo final 124000.00, dua audit. Penutupan dahulu: HTTP 200/422, saldo final 100000.00, kas historis tidak tertaut, satu audit. Fixture sintetis dihapus setelah kedua skenario, server HTTP dihentikan. Suite penuh pada MySQL uji terisolasi **156 tes / 1.564 assertion lulus**; lint helper dan diff check lulus. Kredensial tidak disimpan di repo. Tidak menyentuh DB utama, commit, atau push.

## 2026-11-25 (keselamatan dan pembuktian harness konkurensi)
- Fixture yatim dari tes keselamatan sebelumnya diperiksa dan dihapus hanya setelah identitas sintetis dan MySQL uji port 33348 terverifikasi; pemeriksaan ulang kosong. Setup fixture sekarang menulis ID sebelum transaksi commit agar kegagalan penulisan rollback. `assert` pada verifikasi Python diganti exception eksplisit; proses HTTP `php -S` dikelola langsung tanpa child Artisan.
- Router HTTP pengujian mengikat ID koneksi tiap request ke fixture yang sudah diverifikasi; pemantau lock mensyaratkan kedua koneksi request menunggu primary key shift yang tepat dari koneksi pemegang lock tertentu. Tes keselamatan terpisah menutup regresi rollback, proses server, penanda koneksi, dan filter waiter.
- Instance MySQL baru port 33349 dengan datadir scratch `laundryku-concurrency-verify-db` dimigrasikan hanya setelah guard koneksi lulus. Enam tes keselamatan lulus pada Python normal dan `-O`; dua urutan HTTP konkurensi lulus; suite Laravel **156 tes / 1.564 assertion** lulus. Lint PHP/Python, cache Blade, build Vite dan `git diff --check` lulus. Review independen versi baru masih menunggu; tidak ada perubahan database operasional, commit, atau push.

## 2026-11-25 (penguatan lanjutan harness konkurensi)
- Menutup risiko yang ditunjukkan review harness: guard path scratch, reservasi eksklusif fixture, validasi relasi sebelum cleanup, pemulihan file tanpa bisnis ter-commit, pelaporan unlink gagal, dan pelepasan holder sebelum menunggu request HTTP ketika pembuktian waiter gagal. Perubahan terbatas pada `tests/Concurrency/` serta dokumentasi; `test_harness_safety.py` menambah regresi untuk kondisi gagal dan isolasi fixture.
- Di MySQL uji port 33349/datadir scratch yang diverifikasi, **15 tes keselamatan lulus** pada Python normal dan `-O`; kedua urutan HTTP lulus, dan Laravel **156 tes / 1.564 assertion lulus**. Lint PHP/Python, Blade cache, build Vite, dan diff check lulus. Review independen atas versi terakhir masih berjalan. Tidak ada commit/push atau database utama yang diubah.

## Rekomendasi Langkah Selanjutnya
- Tindak lanjuti review independen harness sebelum menyatakan final. Uji file ekspor di spreadsheet dan nota pada printer 58/80 mm; putuskan kebijakan koreksi stok tertunda; verifikasi QRIS nyata dan Black Box manual. Backup serta persetujuan terpisah wajib sebelum migrasi operasional.

## 2026-11-26 (mode satu lokasi dan cabang lain segera hadir)
- Menonaktifkan multi-cabang melalui `config/features.php` tanpa menghapus tabel atau data cabang. Pada mode ini aplikasi memakai tepat satu cabang aktif per usaha. Nol atau beberapa cabang aktif ditolak HTTP 403; sesi pengalih lama tidak dipakai. Perilaku lama tetap diuji dengan flag multi-cabang eksplisit pada tes regresi.
- Menu profil menampilkan lokasi kerja dan **“Cabang lain: Segera hadir”** tanpa pilihan aktif. Endpoint pengalih POST ditolak HTTP 403. Pilihan cabang di form kasir, filter laporan/ekspor dan rekonsiliasi disembunyikan; parameter filter cabang pada URL ditolak. Kasir baru ditugaskan ke lokasi dari konteks server, bukan nilai pilihan yang dikirim klien.
- Tes fitur `SingleLocationModeTest.php` menutup pemilihan otomatis, POST langsung, input cabang manipulatif, filter URL, dan lebih dari satu lokasi aktif. Koneksi MySQL uji `laundryku_testing` port 33349/datadir scratch diverifikasi sebelum suite: **162 tes / 1.610 assertion lulus**. Build Vite, Blade cache, lint PHP dan `git diff --check` lulus. Area privat belum diaudit via browser karena sesi login tidak tersedia; `127.0.0.1:8000/login` HTTP 200, sedangkan `laundryku.test/login` HTTP 500. Review independen fitur masih berlangsung. Tidak ada migrasi DB operasional, commit atau push.

## Rekomendasi Langkah Selanjutnya
- Tuntaskan review kode dan audit browser area privat dengan login melalui vault; jika ada lebih dari satu cabang aktif, pilih satu lokasi operasional melalui keputusan/prosedur data terpisah sebelum memakai mode ini. Black Box manual serta pengujian printer/spreadsheet/QRIS nyata tetap diperlukan. Backup, review migrasi dan persetujuan khusus wajib sebelum mengubah database operasional.
