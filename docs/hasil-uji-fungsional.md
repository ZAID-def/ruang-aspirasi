# Hasil uji fungsional (14 skenario Tabel III.6)

Diuji otomatis oleh pengembang dengan browser headless (Playwright) terhadap aplikasi Laravel 13 yang terhubung ke MariaDB 10.11, memakai data simulasi, pada 24 November 2026. Setiap skenario diperiksa di antarmuka lalu dicocokkan langsung ke basis data.

> Catatan: ini verifikasi fungsi oleh tim (baris "Tim Capstone" di Tabel III.5). Validasi bersama guru dan pegawai (walkthrough, SUS, TAM) tetap harus dilakukan terpisah.

| No | Skenario | Aktor | Kebutuhan | Status | Bukti |
|---|---|---|---|---|---|
| 1 | Masuk pertama kali dengan akun terdaftar | Guru | KF-01 | Lulus | halaman persetujuan tampil=True, mendarat di /beranda |
| 2 | Masuk dengan akun tidak terdaftar | — | KF-01, KNF-01 | Lulus | pesan="Akses ditolak. Nomor induk atau kata sandi tidak valid, atau akun tidak aktif.", akses /aspirasi/1 diarahkan ke /masuk |
| 3 | Mengajukan aspirasi lengkap dengan lampiran | Guru | KF-02 | Lulus | kode ASP-2611-0033, status Diajukan, EXIF tersisa=0 tag |
| 4 | Mengajukan aspirasi dengan mode anonim | Pegawai | KF-03, KNF-02 | Lulus | ASP-2611-0034: Pengelola & Pimpinan melihat "Anonim", jejak audit tanpa pengguna_id, relasi tersimpan terpisah di identitas_penyampai |
| 5 | Menolak aspirasi tanpa mengisi alasan | Pegawai pengelola aspirasi | KF-05 | Lulus | pesan: Alasan penolakan wajib diisi. Aspirasi tidak disimpan sebagai Ditolak.; status tetap Diajukan |
| 6 | Mengklasifikasi aspirasi ke subkategori AMN-04 | Pegawai pengelola aspirasi | KF-06, KF-09 | Lulus | urgensi Tinggi, diverifikasi 2026-11-30 14:58:09, tenggat 2026-12-02 14:58:00 (2 hari kerja) |
| 7 | Menugaskan aspirasi ke unit sarana prasarana | Pegawai pengelola aspirasi | KF-07 | Lulus | muncul di antrean Sarpras=True, di antrean TIK=False |
| 8 | Mencatat tindak lanjut dan bukti penyelesaian | Pegawai unit penanggung jawab | KF-08, KF-10 | Lulus | status Selesai, bukti tersimpan, penyampai menerima notifikasi |
| 9 | Membiarkan aspirasi melewati tenggat SLA | Sistem; guru dengan tugas tambahan | KF-09 | Lulus | perintah terjadwal: "1 aspirasi dieskalasi, 0 aspirasi ditutup otomatis."; tampil di daftar eskalasi pimpinan dan KPI dashboard |
| 10 | Mengonfirmasi penyelesaian dan mengisi survei kepuasan | Guru | KF-11 | Lulus | status Ditutup, skor 4 tersimpan |
| 11 | Mengajukan pembukaan kembali karena tindak lanjut belum sesuai | Pegawai | KF-11 | Lulus | status Diproses, catatan "Dibuka kembali: Internet masih putus setiap 10 menit." |
| 12 | Membuka dashboard dengan filter periode | Guru dengan tugas tambahan | KF-12 | Lulus | 30 hari: 29 = SQL 29; seluruh: 34 = SQL 34; judul "100% aspirasi selesai sesuai tenggat SLA" |
| 13 | Mengakses aspirasi milik unit lain atau subkategori sensitif | Pegawai unit TIK | KNF-02, KNF-03 | Lulus | unit TIK → tiket Sarpras 403, tiket sensitif 403, data master 403; cari kode: "Akses ditolak sesuai matriks hak akses."; identitas penyampai sensitif bagi Pengelola: "Disembunyikan (subkategori sensitif)" |
| 14 | Memeriksa riwayat perubahan status | Pegawai pengelola aspirasi | KF-14, KNF-04 | Lulus | 6 riwayat status ASP-2611-0033 tercatat dengan pelaku, waktu, status lama-baru; percobaan hapus log: "Jejak audit tidak dapat dihapus." |

Hasil: 14 dari 14 skenario lulus.

Skrip uji: `docs/uji_skenario.py` (butuh Python 3, Playwright, Pillow, klien `mysql`, dan aplikasi berjalan di http://127.0.0.1:8000 dengan data simulasi baru).