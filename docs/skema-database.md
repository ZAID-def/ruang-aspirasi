# Skema database Ruang Aspirasi

Basis data relasional MySQL hasil migrasi Laravel (`database/migrations`). Entitas mengikuti Tabel III.13 proposal. Prinsip utamanya pemisahan identitas: tabel `aspirasi` tidak punya kolom penyampai; relasinya disimpan di `identitas_penyampai`.

Selain 16 tabel di bawah, Laravel memakai tabel teknis `sessions`, `password_reset_tokens`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, dan `migrations`.

## ERD

```mermaid
erDiagram
  pengguna {
    bigint id
    varchar nomor_induk
    varchar nama
    varchar email
    varchar password
    enum kelompok
    varchar jabatan
    bigint unit_id
    tinyint aktif
    timestamp waktu_persetujuan
    varchar remember_token
    timestamp created_at
    timestamp updated_at
  }
  peran {
    bigint id
    varchar kode
    varchar nama_peran
  }
  pengguna_peran {
    bigint pengguna_id
    bigint peran_id
  }
  unit {
    bigint id
    varchar kode
    varchar nama
    bigint koordinator_id
    timestamp created_at
    timestamp updated_at
  }
  kategori {
    bigint id
    varchar kode
    varchar nama
    timestamp created_at
    timestamp updated_at
  }
  subkategori {
    bigint id
    varchar kode
    bigint kategori_id
    varchar nama
    bigint unit_default_id
    enum urgensi_default
    tinyint sensitif
    tinyint keselamatan
    tinyint aktif
    timestamp created_at
    timestamp updated_at
  }
  lokasi {
    bigint id
    varchar nama
    smallint urutan
    tinyint aktif
    timestamp created_at
    timestamp updated_at
  }
  aturan_sla {
    bigint id
    enum urgensi
    smallint batas_verifikasi
    enum satuan_verifikasi
    smallint batas_penyelesaian
    enum satuan_penyelesaian
    bigint diubah_oleh
    timestamp created_at
    timestamp updated_at
  }
  aspirasi {
    bigint id
    varchar kode_tiket
    bigint subkategori_id
    varchar judul
    text deskripsi
    varchar lokasi
    enum urgensi
    enum status
    tinyint anonim
    bigint unit_id
    datetime tenggat
    enum status_sebelum_eskalasi
    tinyint pernah_dieskalasi
    datetime waktu_diverifikasi
    datetime waktu_selesai
    datetime waktu_ditutup
    timestamp created_at
    timestamp updated_at
  }
  identitas_penyampai {
    bigint aspirasi_id
    bigint pengguna_id
  }
  lampiran {
    bigint id
    bigint aspirasi_id
    varchar nama_berkas
    varchar path
    varchar jenis
    int ukuran
    timestamp created_at
    timestamp updated_at
  }
  tindak_lanjut {
    bigint id
    bigint aspirasi_id
    bigint unit_id
    bigint pengguna_id
    enum jenis
    text catatan
    varchar bukti
    varchar bukti_nama
    timestamp waktu
  }
  riwayat_status {
    bigint id
    bigint aspirasi_id
    enum status_lama
    enum status_baru
    varchar pelaku_peran
    bigint pelaku_id
    text catatan
    timestamp waktu
  }
  survei_kepuasan {
    bigint aspirasi_id
    tinyint skor
    text komentar
    timestamp waktu
  }
  notifikasi {
    bigint id
    bigint pengguna_id
    bigint aspirasi_id
    varchar pesan
    tinyint dibaca
    timestamp created_at
    timestamp updated_at
  }
  log_audit {
    bigint id
    bigint pengguna_id
    varchar label
    varchar peran
    varchar aksi
    varchar objek
    varchar ip
    timestamp waktu
  }
  survei_kepuasan ||--|| aspirasi : "aspirasi_id"
  notifikasi }o--|| aspirasi : "aspirasi_id"
  notifikasi }o--|| pengguna : "pengguna_id"
  riwayat_status }o--|| aspirasi : "aspirasi_id"
  riwayat_status }o--|| pengguna : "pelaku_id"
  lampiran }o--|| aspirasi : "aspirasi_id"
  tindak_lanjut }o--|| aspirasi : "aspirasi_id"
  tindak_lanjut }o--|| pengguna : "pengguna_id"
  tindak_lanjut }o--|| unit : "unit_id"
  log_audit }o--|| pengguna : "pengguna_id"
  subkategori }o--|| kategori : "kategori_id"
  subkategori }o--|| unit : "unit_default_id"
  aturan_sla }o--|| pengguna : "diubah_oleh"
  pengguna }o--|| unit : "unit_id"
  pengguna_peran }o--|| pengguna : "pengguna_id"
  pengguna_peran }o--|| peran : "peran_id"
  identitas_penyampai ||--|| aspirasi : "aspirasi_id"
  identitas_penyampai }o--|| pengguna : "pengguna_id"
  unit }o--|| pengguna : "koordinator_id"
  aspirasi }o--|| subkategori : "subkategori_id"
  aspirasi }o--|| unit : "unit_id"
```

## Kamus data

### pengguna

Akun guru dan pegawai. Kata sandi disimpan sebagai hash bcrypt.

| Kolom | Tipe | Null | Kunci | Keterangan |
|---|---|---|---|---|
| id | bigint(20) unsigned | tidak | PK |  |
| nomor_induk | varchar(30) | tidak | unik |  |
| nama | varchar(120) | tidak |  |  |
| email | varchar(150) | ya | unik |  |
| password | varchar(255) | tidak |  |  |
| kelompok | enum('guru','pegawai') | tidak |  |  |
| jabatan | varchar(150) | ya |  |  |
| unit_id | bigint(20) unsigned | ya | FK → unit |  |
| aktif | tinyint(1) | tidak |  | bawaan: 1 |
| waktu_persetujuan | timestamp | ya |  |  |
| remember_token | varchar(100) | ya |  |  |
| created_at | timestamp | ya |  |  |
| updated_at | timestamp | ya |  |  |

### peran

Empat peran sistem (Tabel III.7).

| Kolom | Tipe | Null | Kunci | Keterangan |
|---|---|---|---|---|
| id | bigint(20) unsigned | tidak | PK |  |
| kode | varchar(4) | tidak | unik |  |
| nama_peran | varchar(60) | tidak |  |  |

### pengguna_peran

Peran yang dimiliki tiap pengguna; Penyampai otomatis.

| Kolom | Tipe | Null | Kunci | Keterangan |
|---|---|---|---|---|
| pengguna_id | bigint(20) unsigned | tidak | PK, FK → pengguna |  |
| peran_id | bigint(20) unsigned | tidak | PK, FK → peran |  |

### unit

Unit penanggung jawab tindak lanjut.

| Kolom | Tipe | Null | Kunci | Keterangan |
|---|---|---|---|---|
| id | bigint(20) unsigned | tidak | PK |  |
| kode | varchar(10) | tidak | unik |  |
| nama | varchar(100) | tidak |  |  |
| koordinator_id | bigint(20) unsigned | ya | FK → pengguna |  |
| created_at | timestamp | ya |  |  |
| updated_at | timestamp | ya |  |  |

### kategori

Kategori aspirasi (Tabel III.14).

| Kolom | Tipe | Null | Kunci | Keterangan |
|---|---|---|---|---|
| id | bigint(20) unsigned | tidak | PK |  |
| kode | varchar(3) | tidak | unik |  |
| nama | varchar(100) | tidak |  |  |
| created_at | timestamp | ya |  |  |
| updated_at | timestamp | ya |  |  |

### subkategori

Subkategori dengan unit default, urgensi default, penanda sensitif dan keselamatan.

| Kolom | Tipe | Null | Kunci | Keterangan |
|---|---|---|---|---|
| id | bigint(20) unsigned | tidak | PK |  |
| kode | varchar(6) | tidak | unik |  |
| kategori_id | bigint(20) unsigned | tidak | FK → kategori |  |
| nama | varchar(120) | tidak |  |  |
| unit_default_id | bigint(20) unsigned | tidak | FK → unit |  |
| urgensi_default | enum('Tinggi','Sedang','Rendah') | tidak |  | bawaan: Sedang |
| sensitif | tinyint(1) | tidak |  | bawaan: 0 |
| keselamatan | tinyint(1) | tidak |  | bawaan: 0 |
| aktif | tinyint(1) | tidak |  | bawaan: 1 |
| created_at | timestamp | ya |  |  |
| updated_at | timestamp | ya |  |  |

### lokasi

Daftar pilihan dropdown lokasi di formulir aspirasi. Aspirasi menyimpan lokasi sebagai teks, sehingga isian manual (Lainnya) tetap bisa disimpan.

| Kolom | Tipe | Null | Kunci | Keterangan |
|---|---|---|---|---|
| id | bigint(20) unsigned | tidak | PK |  |
| nama | varchar(100) | tidak | unik |  |
| urutan | smallint(5) unsigned | tidak |  | bawaan: 0 |
| aktif | tinyint(1) | tidak |  | bawaan: 1 |
| created_at | timestamp | ya |  |  |
| updated_at | timestamp | ya |  |  |

### aturan_sla

Batas verifikasi dan penyelesaian per urgensi (Tabel III.12), dalam jam/hari kerja.

| Kolom | Tipe | Null | Kunci | Keterangan |
|---|---|---|---|---|
| id | bigint(20) unsigned | tidak | PK |  |
| urgensi | enum('Tinggi','Sedang','Rendah') | tidak | unik |  |
| batas_verifikasi | smallint(5) unsigned | tidak |  |  |
| satuan_verifikasi | enum('jam','hari') | tidak |  | bawaan: jam |
| batas_penyelesaian | smallint(5) unsigned | tidak |  |  |
| satuan_penyelesaian | enum('jam','hari') | tidak |  | bawaan: hari |
| diubah_oleh | bigint(20) unsigned | ya | FK → pengguna |  |
| created_at | timestamp | ya |  |  |
| updated_at | timestamp | ya |  |  |

### aspirasi

Isi aspirasi dan status tiket. Tidak menyimpan identitas penyampai.

| Kolom | Tipe | Null | Kunci | Keterangan |
|---|---|---|---|---|
| id | bigint(20) unsigned | tidak | PK |  |
| kode_tiket | varchar(20) | tidak | unik |  |
| subkategori_id | bigint(20) unsigned | tidak | FK → subkategori |  |
| judul | varchar(100) | tidak |  |  |
| deskripsi | text | tidak |  |  |
| lokasi | varchar(150) | tidak |  |  |
| urgensi | enum('Tinggi','Sedang','Rendah') | tidak |  |  |
| status | enum('Diajukan','Perlu Klarifikasi','Diverifikasi','Ditolak','Ditugaskan','Diproses','Menunggu Keputusan','Dieskalasi','Selesai','Ditutup') | tidak | indeks | bawaan: Diajukan |
| anonim | tinyint(1) | tidak |  | bawaan: 0 |
| unit_id | bigint(20) unsigned | ya | FK → unit |  |
| tenggat | datetime | ya | indeks |  |
| status_sebelum_eskalasi | enum('Diajukan','Perlu Klarifikasi','Diverifikasi','Ditolak','Ditugaskan','Diproses','Menunggu Keputusan','Dieskalasi','Selesai','Ditutup') | ya |  |  |
| pernah_dieskalasi | tinyint(1) | tidak |  | bawaan: 0 |
| waktu_diverifikasi | datetime | ya |  |  |
| waktu_selesai | datetime | ya |  |  |
| waktu_ditutup | datetime | ya |  |  |
| created_at | timestamp | ya |  |  |
| updated_at | timestamp | ya |  |  |

### identitas_penyampai

Relasi aspirasi ↔ akun penyampai, dipisah dari isi aspirasi (KNF-02).

| Kolom | Tipe | Null | Kunci | Keterangan |
|---|---|---|---|---|
| aspirasi_id | bigint(20) unsigned | tidak | PK, FK → aspirasi |  |
| pengguna_id | bigint(20) unsigned | tidak | FK → pengguna |  |

### lampiran

Berkas pendukung aspirasi; metadata EXIF foto dihapus saat unggah.

| Kolom | Tipe | Null | Kunci | Keterangan |
|---|---|---|---|---|
| id | bigint(20) unsigned | tidak | PK |  |
| aspirasi_id | bigint(20) unsigned | tidak | FK → aspirasi |  |
| nama_berkas | varchar(200) | tidak |  |  |
| path | varchar(255) | tidak |  |  |
| jenis | varchar(60) | tidak |  |  |
| ukuran | int(10) unsigned | tidak |  |  |
| created_at | timestamp | ya |  |  |
| updated_at | timestamp | ya |  |  |

### tindak_lanjut

Progres, permintaan keputusan, dan penyelesaian dari unit beserta bukti.

| Kolom | Tipe | Null | Kunci | Keterangan |
|---|---|---|---|---|
| id | bigint(20) unsigned | tidak | PK |  |
| aspirasi_id | bigint(20) unsigned | tidak | FK → aspirasi |  |
| unit_id | bigint(20) unsigned | ya | FK → unit |  |
| pengguna_id | bigint(20) unsigned | ya | FK → pengguna |  |
| jenis | enum('Progres','Permintaan keputusan','Penyelesaian') | tidak |  |  |
| catatan | text | tidak |  |  |
| bukti | varchar(255) | ya |  |  |
| bukti_nama | varchar(200) | ya |  |  |
| waktu | timestamp | tidak |  | bawaan: current_timestamp() |

### riwayat_status

Setiap perubahan status: status lama-baru, peran pelaku, waktu. Dasar pelacakan dan SLA.

| Kolom | Tipe | Null | Kunci | Keterangan |
|---|---|---|---|---|
| id | bigint(20) unsigned | tidak | PK |  |
| aspirasi_id | bigint(20) unsigned | tidak | FK → aspirasi |  |
| status_lama | enum('Diajukan','Perlu Klarifikasi','Diverifikasi','Ditolak','Ditugaskan','Diproses','Menunggu Keputusan','Dieskalasi','Selesai','Ditutup') | ya |  |  |
| status_baru | enum('Diajukan','Perlu Klarifikasi','Diverifikasi','Ditolak','Ditugaskan','Diproses','Menunggu Keputusan','Dieskalasi','Selesai','Ditutup') | tidak |  |  |
| pelaku_peran | varchar(4) | tidak |  |  |
| pelaku_id | bigint(20) unsigned | ya | FK → pengguna |  |
| catatan | text | ya |  |  |
| waktu | timestamp | tidak | indeks | bawaan: current_timestamp() |

### survei_kepuasan

Skor kepuasan 1–5 dari penyampai, satu per aspirasi.

| Kolom | Tipe | Null | Kunci | Keterangan |
|---|---|---|---|---|
| aspirasi_id | bigint(20) unsigned | tidak | PK, FK → aspirasi |  |
| skor | tinyint(3) unsigned | tidak |  |  |
| komentar | text | ya |  |  |
| waktu | timestamp | tidak |  | bawaan: current_timestamp() |

### notifikasi

Pemberitahuan dalam aplikasi untuk tiap pengguna.

| Kolom | Tipe | Null | Kunci | Keterangan |
|---|---|---|---|---|
| id | bigint(20) unsigned | tidak | PK |  |
| pengguna_id | bigint(20) unsigned | tidak | FK → pengguna |  |
| aspirasi_id | bigint(20) unsigned | ya | FK → aspirasi |  |
| pesan | varchar(255) | tidak |  |  |
| dibaca | tinyint(1) | tidak |  | bawaan: 0 |
| created_at | timestamp | ya |  |  |
| updated_at | timestamp | ya |  |  |

### log_audit

Jejak audit; hanya bisa ditambah (KNF-04).

| Kolom | Tipe | Null | Kunci | Keterangan |
|---|---|---|---|---|
| id | bigint(20) unsigned | tidak | PK |  |
| pengguna_id | bigint(20) unsigned | ya | FK → pengguna |  |
| label | varchar(60) | ya |  |  |
| peran | varchar(4) | ya |  |  |
| aksi | varchar(255) | tidak |  |  |
| objek | varchar(255) | ya |  |  |
| ip | varchar(45) | ya |  |  |
| waktu | timestamp | tidak | indeks | bawaan: current_timestamp() |
