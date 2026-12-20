# Ruang Aspirasi — SMK IT Baitul Aziz Majalaya

Sistem manajemen aspirasi dan umpan balik guru dan pegawai untuk evaluasi berkelanjutan terhadap kualitas layanan dan fasilitas internal sekolah.
Ini adalah implementasi dari rancangan di Proposal Capstone Design Project (Plenger Team), dibangun dengan **Laravel 13 + MySQL**.

## Kebutuhan

- PHP **8.3 atau lebih baru**, dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`, dan `exif`
- MySQL 8 atau MariaDB 10.6+
- Laragon atau XAMPP (versi PHP 8.3+) sudah cukup untuk menjalankannya di laptop

Folder `vendor/` sudah disertakan, jadi `composer install` tidak wajib. Kalau mau memasang ulang dependensi, jalankan `composer install`.

## Cara menjalankan (lokal)

1. Ekstrak folder `ruang-aspirasi`, lalu buka terminal di folder itu.
2. Salin konfigurasi: `cp .env.example .env` (di Windows: `copy .env.example .env`).
3. Buat database kosong bernama `ruang_aspirasi` di phpMyAdmin (collation `utf8mb4_unicode_ci`).
   Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di `.env` (bawaan XAMPP/Laragon: `root` tanpa kata sandi).
4. Jalankan:
   ```
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
5. Buka http://localhost:8000 lalu masuk dengan salah satu akun simulasi di bawah.

**Alternatif tanpa terminal:** impor `database/ruang_aspirasi.sql` lewat phpMyAdmin ke database `ruang_aspirasi`. Isinya struktur tabel plus data simulasi yang sama dengan hasil `migrate --seed`. Setelah itu tetap jalankan `php artisan key:generate` dan `php artisan serve`.

## Akun simulasi

Kata sandi semua akun: `aspirasi`. Daftar ini juga muncul di halaman masuk selama `APP_ENV` bukan `production`.

Data simulasi dibuat seimbang:
- Setiap akun mengajukan **4 aspirasi** (32 total), 1 di antaranya anonim.
- Setiap unit (Sarana dan Prasarana, Teknologi Informasi, Tata Usaha, Pimpinan) menerima **6 aspirasi** dengan status Ditutup, Selesai, Diproses, Ditugaskan, Dieskalasi, dan Menunggu Keputusan, serta masing-masing 1 survei kepuasan. Untuk unit Pimpinan, Menunggu Keputusan diganti satu aspirasi Ditutup otomatis, karena pimpinan tidak meminta keputusan kepada dirinya sendiri.
- Antrean Pengelola berisi 8 aspirasi yang belum ditugaskan: masing-masing 2 Diajukan, Perlu Klarifikasi, Diverifikasi, dan Ditolak.

| Nomor induk | Nama | Peran |
|---|---|---|
| BA-1021 | Rina Hartati (guru) | Penyampai |
| BA-2034 | Dedi Supriadi (pegawai) | Penyampai |
| BA-2011 | Asep Saepudin (pegawai TU) | Penyampai, Pengelola Aspirasi |
| BA-2007 | Yusuf Maulana (koordinator sarpras) | Penyampai, Unit Penanggung Jawab (Sarana dan Prasarana) |
| BA-2019 | Hendra Gunawan (teknisi TIK) | Penyampai, Unit Penanggung Jawab (TIK) |
| BA-2002 | Lilis Suryani (kepala TU) | Penyampai, Unit Penanggung Jawab (Tata Usaha) |
| BA-1001 | Ahmad Fauzi (kepala sekolah) | Penyampai, Pimpinan |
| BA-1004 | Nur Aini (wakasek sarpras) | Penyampai, Pimpinan |

Akun dengan lebih dari satu peran bisa berganti peran lewat menu di pojok kanan atas.
Saat pertama masuk, setiap akun diminta menyetujui pemrosesan data (UU PDP).

## Penjadwal SLA (timer event)

Eskalasi aspirasi yang melewati tenggat dan penutupan otomatis tujuh hari setelah Selesai dijalankan oleh perintah `php artisan aspirasi:periksa-sla`.

- **Di server:** pasang cron `* * * * * cd /path/ruang-aspirasi && php artisan schedule:run >> /dev/null 2>&1` (perintah ini berjalan tiap 5 menit).
- **Di laptop:** jalankan `php artisan schedule:work` di terminal terpisah.
- **Tanpa cron:** aplikasi juga memeriksa SLA paling sering sekali per menit setiap kali ada pengguna yang membuka halaman.

Tenggat dihitung dalam jam dan hari kerja sekolah. Atur di `.env`:
`ASPIRASI_HARI_KERJA=1,2,3,4,5` (1 = Senin), `ASPIRASI_JAM_MULAI=07:00`, `ASPIRASI_JAM_SELESAI=15:00`.
Angka SLA per urgensi diubah dari menu **Data master**.

## Pemakaian nyata (tanpa data simulasi)

1. Di `.env`, set `APP_ENV=production`, `APP_DEBUG=false`, `ASPIRASI_DATA_SIMULASI=false`, dan `APP_URL` sesuai domain sekolah.
2. Jalankan `php artisan migrate --seed`. Perintah ini hanya mengisi peran, unit, kategori, dan SLA.
3. Buat akun pengelola pertama: `php artisan aspirasi:buat-pengelola`.
4. Masuk dengan akun itu, lalu tambahkan guru dan pegawai lain di **Data master → Pengguna**.
5. Pasang cron penjadwal (lihat di atas) dan jalankan `php artisan config:cache` dan `php artisan view:cache`.
6. Pastikan folder `storage/` dan `bootstrap/cache/` bisa ditulis oleh web server. Arahkan document root ke folder `public/`.

Lampiran dan bukti disimpan di `storage/app/private` (tidak bisa diakses langsung lewat URL) dan hanya dikirim ke pengguna yang berhak membaca tiketnya.
Cadangkan database setiap hari (KNF-09), misalnya: `mysqldump ruang_aspirasi > cadangan-$(date +%F).sql`.

## Peta kebutuhan ke kode

| Kebutuhan | Lokasi |
|---|---|
| KF-01 Masuk + persetujuan data | `AuthController`, `WajibPersetujuan` |
| Dropdown lokasi + isian manual Lainnya | `partials/lokasi.blade.php`, tabel `lokasi`, Data master → Lokasi |
| KF-02/03 Pengajuan + mode anonim | `AspirasiController@store`, `AlurAspirasi::ajukan`, tabel `identitas_penyampai` |
| KF-04 Aspirasi Saya + riwayat | `AspirasiController@milikSaya`, `aspirasi/detail.blade.php` |
| KF-05–07 Verifikasi, klasifikasi, urgensi, penugasan | `AlurAspirasi::verifikasi/tolak/mintaKlarifikasi/tugaskan` |
| KF-08 Tindak lanjut + bukti | `AlurAspirasi::progres/selesaikan` |
| KF-09 SLA + eskalasi | `JamKerja`, `AlurAspirasi::periksaSla`, `aspirasi:periksa-sla` |
| KF-10 Notifikasi | tabel `notifikasi`, ikon lonceng |
| KF-11 Konfirmasi, survei, buka kembali | `AlurAspirasi::konfirmasi/bukaKembali` |
| KF-12 Dashboard | `DashboardController@index` |
| KF-13 Data master | `MasterController` |
| KF-14 Jejak audit | `Audit`, model `LogAudit` (tidak bisa diubah/dihapus) |
| KF-15 Ekspor laporan | `/dashboard/ekspor.csv`, `/laporan/cetak` (cetak atau simpan PDF) |
| Matriks hak akses (Tabel III.8) | `AksesAspirasi`, middleware `CekPeran` |

Dokumen pendukung ada di folder `docs/`: skema database (ERD dan kamus data) dan hasil uji fungsional 14 skenario Tabel III.6.
