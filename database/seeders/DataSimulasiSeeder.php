<?php

namespace Database\Seeders;

use App\Models\Notifikasi;
use App\Models\Pengguna;
use App\Models\Peran;
use App\Models\Subkategori;
use App\Models\Unit;
use App\Services\AlurAspirasi;
use App\Services\Pelaku;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;

/**
 * Data simulasi seimbang untuk pengujian prototipe (bukan aspirasi nyata).
 *
 * - 8 akun, masing-masing mengajukan tepat 4 aspirasi (32 total), 1 di antaranya anonim.
 * - Tiap unit (Sarana dan Prasarana, Teknologi Informasi, Tata Usaha, Pimpinan) menerima 6 aspirasi
 *   dengan campuran status yang sama: Ditutup, Selesai, Diproses, Ditugaskan, Dieskalasi,
 *   Menunggu Keputusan (unit Pimpinan: Ditutup otomatis sebagai pengganti), dan masing-masing 1 survei.
 * - 8 aspirasi belum ditugaskan untuk antrean Pengelola: 2 Diajukan, 2 Perlu Klarifikasi, 2 Diverifikasi, 2 Ditolak.
 *
 * Seluruh aspirasi dibuat lewat AlurAspirasi dengan waktu dimundurkan, sehingga riwayat status,
 * SLA, eskalasi, notifikasi, dan jejak audit konsisten. Kata sandi semua akun: aspirasi
 */
class DataSimulasiSeeder extends Seeder
{
    private array $u = [];

    public function run(): void
    {
        $unit = Unit::pluck('id', 'kode');
        $peran = Peran::pluck('id', 'kode');
        $akun = [
            ['rina', 'BA-1021', 'Rina Hartati', 'guru', 'Guru produktif RPL, wali kelas XI RPL 2', null, ['P']],
            ['dedi', 'BA-2034', 'Dedi Supriadi', 'pegawai', 'Petugas kebersihan', null, ['P']],
            ['asep', 'BA-2011', 'Asep Saepudin', 'pegawai', 'Staf tata usaha, pengelola aspirasi', 'TU', ['P', 'PG']],
            ['yusuf', 'BA-2007', 'Yusuf Maulana', 'pegawai', 'Koordinator sarana dan prasarana', 'SAR', ['P', 'UN']],
            ['hendra', 'BA-2019', 'Hendra Gunawan', 'pegawai', 'Teknisi TIK', 'TIK', ['P', 'UN']],
            ['lilis', 'BA-2002', 'Lilis Suryani', 'pegawai', 'Kepala tata usaha', 'TU', ['P', 'UN']],
            ['ahmad', 'BA-1001', 'Ahmad Fauzi', 'guru', 'Kepala sekolah (guru dengan tugas tambahan)', 'PIM', ['P', 'PM']],
            ['nur', 'BA-1004', 'Nur Aini', 'guru', 'Wakil kepala sekolah bidang sarana prasarana', 'PIM', ['P', 'PM']],
        ];
        foreach ($akun as [$key, $ni, $nama, $kel, $jab, $un, $pr]) {
            $p = Pengguna::updateOrCreate(['nomor_induk' => $ni], [
                'nama' => $nama, 'email' => $key.'@smkit-baitulaziz.sch.id', 'password' => 'aspirasi',
                'kelompok' => $kel, 'jabatan' => $jab, 'unit_id' => $un ? $unit[$un] : null, 'aktif' => true,
            ]);
            $p->peran()->sync(collect($pr)->map(fn ($k) => $peran[$k]));
            $this->u[$key] = $p;
        }
        foreach (['SAR' => 'yusuf', 'TIK' => 'hendra', 'TU' => 'lilis', 'PIM' => 'ahmad'] as $k => $who) {
            Unit::where('kode', $k)->update(['koordinator_id' => $this->u[$who]->id]);
        }

        $alur = app(AlurAspirasi::class);
        $now = Carbon::now();
        $PG = Pelaku::sebagai($this->u['asep'], 'PG');
        $PM = Pelaku::sebagai($this->u['ahmad'], 'PM');
        $pelakuUnit = [
            'SAR' => Pelaku::sebagai($this->u['yusuf'], 'UN'), 'TIK' => Pelaku::sebagai($this->u['hendra'], 'UN'),
            'TU' => Pelaku::sebagai($this->u['lilis'], 'UN'), 'PIM' => $PM,
        ];
        // Waktu: n hari kerja lalu pada jam tertentu (+ menit geser agar urutan antarunit rapi).
        $hk = function (int $n, string $jam, int $geser = 0) use ($now) {
            $d = $now->copy()->startOfDay();
            while ($n > 0) {
                $d->subDay();
                if ($d->isWeekday()) {
                    $n--;
                }
            }
            while (! $d->isWeekday()) {
                $d->subDay();
            }
            [$h, $m] = explode(':', $jam);

            return $d->setTime((int) $h, (int) $m)->addMinutes($geser);
        };

        // [penyampai, subkategori, judul, deskripsi, lokasi, anonim, skenario, unit penanggung jawab]
        $data = [
            // ---- Sarana dan Prasarana ----
            ['rina', 'SAR-01', 'Kipas angin kelas XI RPL 2 mati', 'Dua kipas angin di kelas XI RPL 2 tidak berputar sejak Senin. Kelas terasa sangat panas setelah pukul 10.', 'Gedung A, ruang 204', false, 'ditutup', 'SAR'],
            ['dedi', 'SAR-02', 'Kursi lab praktik banyak yang patah', 'Sekitar 15 kursi di lab praktik RPL patah kaki atau sandarannya, sebagian siswa berdiri saat praktik.', 'Lab RPL', true, 'selesai', 'SAR'],
            ['hendra', 'SAR-03', 'Air toilet guru lantai 2 mati', 'Air di toilet guru lantai 2 tidak mengalir sejak pagi sehingga toilet tidak bisa dipakai.', 'Gedung A lantai 2', false, 'diproses', 'SAR'],
            ['lilis', 'KBR-01', 'Debu menumpuk di perpustakaan', 'Rak dan meja baca perpustakaan berdebu tebal, beberapa guru bersin saat mencari buku.', 'Perpustakaan', false, 'ditugaskan', 'SAR'],
            ['ahmad', 'SAR-02', 'Atap lab TKJ bocor saat hujan', 'Atap di atas meja praktik lab TKJ bocor saat hujan deras sehingga perangkat harus ditutup plastik.', 'Lab TKJ, gedung B', false, 'eskalasi', 'SAR'],
            ['nur', 'SAR-04', 'AC ruang guru perlu diganti', 'AC ruang guru sudah tidak dingin meski sudah diservis dua kali dalam enam bulan terakhir.', 'Ruang guru lantai 1', false, 'keputusan', 'SAR'],
            // ---- Teknologi Informasi ----
            ['yusuf', 'TIK-01', 'Wi-Fi ruang guru putus-putus', 'Koneksi Wi-Fi di ruang guru sering terputus setiap 10–15 menit sehingga pengisian nilai daring terganggu.', 'Ruang guru lantai 1', false, 'ditutup', 'TIK'],
            ['rina', 'TIK-02', 'Proyektor ruang X TKJ 1 buram', 'Gambar proyektor sangat buram dan berwarna kekuningan sehingga materi presentasi sulit dibaca.', 'Gedung B, ruang 105', false, 'selesai', 'TIK'],
            ['lilis', 'TIK-03', 'Akun e-rapor wali kelas tidak bisa masuk', 'Tiga wali kelas tidak bisa masuk ke e-rapor sejak pembaruan sistem kemarin.', 'Ruang TU', true, 'diproses', 'TIK'],
            ['asep', 'TIK-02', 'Komputer layanan TU sangat lambat', 'Komputer di meja layanan tata usaha butuh lebih dari lima menit untuk menyala dan sering macet saat mencetak.', 'Ruang TU', false, 'ditugaskan', 'TIK'],
            ['dedi', 'TIK-01', 'Internet lab komputer 1 mati', 'Internet di lab komputer 1 mati sejak pagi sehingga praktik siswa terganggu.', 'Lab komputer 1', false, 'eskalasi', 'TIK'],
            ['ahmad', 'TIK-02', 'Perlu tambahan komputer lab multimedia', 'Delapan komputer lab multimedia sudah tidak bisa menjalankan aplikasi desain yang dipakai praktik.', 'Lab multimedia', false, 'keputusan', 'TIK'],
            // ---- Tata Usaha ----
            ['nur', 'ADM-01', 'Format surat tugas belum seragam', 'Setiap bagian memakai format surat tugas yang berbeda sehingga sering dikembalikan oleh dinas.', 'Tata usaha', false, 'ditutup', 'TU'],
            ['hendra', 'ADM-02', 'Data kepangkatan di sistem sekolah tidak sesuai', 'Data riwayat kepangkatan di sistem sekolah tidak sesuai dengan SK terakhir yang sudah diserahkan.', 'Tata usaha', true, 'selesai', 'TU'],
            ['dedi', 'ADM-03', 'Uang transport pendamping PKL belum cair', 'Uang transport pendampingan PKL bulan lalu belum dibayarkan kepada pegawai pendamping.', 'Tata usaha, bagian keuangan', false, 'diproses', 'TU'],
            ['rina', 'KPG-02', 'Usulan pelatihan pembuatan soal HOTS', 'Usul diadakan pelatihan internal pembuatan soal HOTS sebelum penilaian akhir semester.', 'Aula', false, 'ditugaskan', 'TU'],
            ['yusuf', 'ADM-03', 'Pengembalian dana belanja kegiatan belum diproses', 'Nota belanja kegiatan bulan lalu sudah diserahkan tetapi dana talangan belum dikembalikan.', 'Tata usaha, bagian keuangan', false, 'eskalasi', 'TU'],
            ['asep', 'KPG-03', 'Usulan ruang laktasi untuk pegawai', 'Belum ada ruang khusus untuk pegawai yang menyusui; selama ini memakai ruang UKS bergantian dengan siswa.', 'Gedung A', false, 'keputusan', 'TU'],
            // ---- Pimpinan ----
            ['hendra', 'TKB-01', 'Usulan jadwal piket ruang guru bergilir', 'Usul agar kebersihan dan kerapian ruang guru dijadwalkan bergilir per rumpun mata pelajaran.', 'Ruang guru', false, 'ditutup', 'PIM'],
            ['lilis', 'TKB-02', 'Informasi dinas sering terlambat sampai', 'Informasi dari dinas sering baru diteruskan satu-dua hari kemudian lewat grup pesan yang terlalu ramai.', '—', false, 'tutup-otomatis', 'PIM'],
            ['dedi', 'KPG-08', 'Pembagian shift kebersihan dirasa tidak adil', 'Pembagian shift sore dan hari Sabtu selalu diberikan kepada orang yang sama sejak tiga bulan terakhir.', '—', false, 'selesai', 'PIM'],
            ['yusuf', 'KPG-04', 'Kelebihan jam kerja saat kegiatan belum diperhitungkan', 'Jam kerja tambahan saat kegiatan akhir pekan belum pernah diperhitungkan sebagai lembur atau pengganti hari.', '—', true, 'diproses', 'PIM'],
            ['asep', 'TKB-01', 'Usulan SOP izin keluar pada jam kerja', 'Belum ada prosedur tertulis untuk izin keluar sekolah pada jam kerja sehingga pencatatannya berbeda-beda.', '—', false, 'ditugaskan', 'PIM'],
            ['rina', 'TKB-03', 'Dugaan penggunaan fasilitas sekolah untuk kepentingan pribadi', 'Fasilitas lab dipakai di luar jam sekolah untuk kegiatan berbayar tanpa izin tertulis.', '—', true, 'eskalasi', 'PIM'],
            // ---- Belum ditugaskan (antrean Pengelola) ----
            ['nur', 'AMN-05', 'Retakan di dinding tangga gedung B', 'Muncul retakan memanjang sekitar satu meter di dinding tangga gedung B antara lantai 1 dan 2.', 'Tangga gedung B', false, 'diajukan', null],
            ['ahmad', 'KBR-03', 'Taman depan sekolah tidak terawat', 'Rumput taman depan sudah tinggi dan beberapa tanaman hias mati sehingga kesan pertama sekolah kurang baik.', 'Taman depan', true, 'diajukan', null],
            ['asep', 'AMN-02', 'Laptop inventaris hilang dari ruang rapat', 'Satu laptop inventaris yang ditinggal di ruang rapat setelah rapat sore tidak ditemukan keesokan harinya.', 'Ruang rapat', true, 'klarifikasi', null],
            ['yusuf', 'ADM-02', 'Berkas kenaikan gaji berkala belum diproses', 'Berkas kenaikan gaji berkala saya belum diproses meski sudah diserahkan.', 'Tata usaha', false, 'klarifikasi', null],
            ['hendra', 'AMN-01', 'Kunci lab jaringan sering hilang', 'Kunci lab jaringan sering tidak ada di tempatnya sehingga praktik terlambat dimulai.', 'Lab jaringan', false, 'diverifikasi', null],
            ['lilis', 'SAR-01', 'Meja guru di kelas XII TKJ goyang', 'Meja guru di kelas XII TKJ 2 goyang dan salah satu lacinya lepas.', 'Gedung B, ruang 201', false, 'diverifikasi', null],
            ['ahmad', 'TKB-02', 'Usulan lomba kebersihan kelas antarsiswa', 'Usul diadakan lomba kebersihan kelas antarsiswa setiap bulan untuk menjaga kebersihan.', 'Seluruh kelas', false, 'ditolak', null],
            ['nur', 'KBR-02', 'Menu kantin kurang bervariasi', 'Menu makanan di kantin hampir sama setiap hari dan pilihan makanan sehat masih sedikit.', 'Kantin', true, 'ditolak', null],
        ];

        $ev = [];
        $at = function (Carbon $t, callable $f) use (&$ev) { $ev[] = [$t->copy(), count($ev), $f]; };
        $sub = fn (string $kode) => Subkategori::where('kode', $kode)->firstOrFail();
        $alasanTolak = [
            'TKB-02' => 'Di luar cakupan: menyangkut kegiatan kesiswaan. Silakan sampaikan kepada wakil kepala sekolah bidang kesiswaan.',
            'KBR-02' => 'Di luar cakupan: kantin dikelola koperasi sekolah. Aspirasi sudah diteruskan secara lisan kepada pengurus koperasi.',
        ];
        $klarifikasi = [
            'AMN-02' => 'Mohon sebutkan nomor inventaris laptop dan waktu terakhir laptop terlihat.',
            'ADM-02' => 'Mohon sebutkan tanggal penyerahan berkas dan nomor SK kenaikan gaji berkala terakhir.',
        ];
        $urutanUnit = ['SAR' => 0, 'TIK' => 10, 'TU' => 20, 'PIM' => 30, null => 40];
        $tanggapan = [
            'SAR' => ['Teknisi sarpras sudah mengecek ke lokasi.', 'Perbaikan selesai dan sudah dicek ulang.'],
            'TIK' => ['Teknisi TIK sudah mendiagnosis masalah.', 'Perangkat sudah diperbaiki dan diuji.'],
            'TU' => ['Bagian tata usaha sedang memeriksa berkas terkait.', 'Berkas sudah diproses dan diserahkan.'],
            'PIM' => ['Pimpinan sudah membahas dalam rapat koordinasi.', 'Keputusan pimpinan sudah disampaikan dalam rapat dinas.'],
        ];
        $permintaan = [
            'SAR' => 'Penggantian membutuhkan anggaran di luar rencana tahun berjalan.',
            'TIK' => 'Pengadaan komputer baru memerlukan persetujuan anggaran kepala sekolah.',
            'TU' => 'Penyediaan ruang baru memerlukan keputusan kebijakan dan anggaran pimpinan.',
        ];
        $skor = ['SAR' => 4, 'TIK' => 3, 'TU' => 5, 'PIM' => 4];

        foreach ($data as $i => [$siapa, $kode, $judul, $desk, $lok, $anon, $sk, $un]) {
            $g = $urutanUnit[$un] + $i % 6;
            $s = $sub($kode);
            $verifikator = $s->sensitif ? $PM : $PG;
            $pu = $un ? $pelakuUnit[$un] : null;
            $ref = new \stdClass;
            $get = fn () => $ref->a->fresh(['subkategori', 'unit']);
            $ajukan = function (Carbon $t) use ($at, $alur, $siapa, $s, $judul, $desk, $lok, $anon, $ref, $i) {
                $at($t, function () use ($alur, $siapa, $s, $judul, $desk, $lok, $anon, $ref, $i) {
                    $lamp = $i % 4 === 1 ? [UploadedFile::fake()->image('foto_'.strtolower($s->kode).'.jpg', 800, 600)] : [];
                    $ref->a = $alur->ajukan($this->u[$siapa], ['subkategori_id' => $s->id, 'judul' => $judul, 'deskripsi' => $desk, 'lokasi' => $lok, 'anonim' => $anon], $lamp);
                });
            };
            $verif = fn (Carbon $t) => $at($t, fn () => $alur->verifikasi($verifikator, $get(), $s->id, null));
            $tugas = fn (Carbon $t) => $s->sensitif ? null : $at($t, fn () => $alur->tugaskan($PG, $get(), $unit[$un]));
            $mulai = fn (Carbon $t) => $at($t, fn () => $alur->mulai($pu, $get()));
            $prog = fn (Carbon $t) => $at($t, fn () => $alur->progres($pu, $get(), $tanggapan[$un][0]));
            $selesai = fn (Carbon $t) => $at($t, fn () => $alur->selesaikan($pu, $get(), $tanggapan[$un][1], UploadedFile::fake()->image('bukti_'.strtolower($s->kode).'.jpg', 800, 600)));
            $awal = fn (int $n) => [$hk($n, '08:00', $g), $hk($n, '09:00', $g), $hk($n, '09:30', $g)];

            switch ($sk) {
                case 'ditutup':
                    [$a, $b, $c] = $awal(30 - $g % 10);
                    $ajukan($a); $verif($b); $tugas($c);
                    $mulai($hk(29 - $g % 10, '08:00', $g)); $prog($hk(29 - $g % 10, '11:00', $g));
                    $selesai($hk(27 - $g % 10, '10:00', $g));
                    $at($hk(27 - $g % 10, '13:00', $g), fn () => $alur->konfirmasi($this->u[$siapa], $get(), $skor[$un], 'Terima kasih, sudah ditangani.'));
                    break;
                case 'tutup-otomatis':
                    [$a, $b, $c] = $awal(22);
                    $ajukan($a); $verif($b); $tugas($c);
                    $mulai($hk(21, '08:00', $g)); $selesai($hk(18, '10:00', $g));
                    break;
                case 'selesai':
                    [$a, $b, $c] = $awal(6);
                    $ajukan($a); $verif($b); $tugas($c);
                    $mulai($hk(5, '08:00', $g)); $prog($hk(4, '10:00', $g)); $selesai($hk(1, '11:00', $g));
                    break;
                case 'diproses':
                    [$a, $b, $c] = $awal(4);
                    $ajukan($a); $verif($b); $tugas($c);
                    $mulai($hk(3, '08:00', $g)); $prog($hk(2, '10:00', $g));
                    break;
                case 'ditugaskan':
                    [$a, $b, $c] = $awal(3);
                    $ajukan($a); $verif($b); $tugas($c);
                    break;
                case 'eskalasi':
                    [$a, $b, $c] = $awal(14);
                    $ajukan($a); $verif($b); $tugas($c);
                    $mulai($hk(13, '08:00', $g)); $prog($hk(10, '10:00', $g));
                    break;
                case 'keputusan':
                    [$a, $b, $c] = $awal(5);
                    $ajukan($a); $verif($b); $tugas($c);
                    $mulai($hk(4, '08:00', $g));
                    $at($hk(3, '10:00', $g), fn () => $alur->ajukanKeputusan($pu, $get(), $permintaan[$un]));
                    break;
                case 'diajukan':
                    $ajukan($now->copy()->subMinutes(30 + 40 * ($i % 2)));
                    break;
                case 'klarifikasi':
                    $ajukan($hk(2, '08:30', $g));
                    $at($hk(2, '10:00', $g), fn () => $alur->mintaKlarifikasi($PG, $get(), $klarifikasi[$kode]));
                    break;
                case 'diverifikasi':
                    $ajukan($hk(2, '09:00', $g)); $verif($hk(1, '09:00', $g));
                    break;
                case 'ditolak':
                    $ajukan($hk(8, '08:30', $g));
                    $at($hk(8, '10:00', $g), fn () => $alur->tolak($PG, $get(), $alasanTolak[$kode]));
                    break;
            }
        }

        usort($ev, fn ($x, $y) => [$x[0]->getTimestamp(), $x[1]] <=> [$y[0]->getTimestamp(), $y[1]]);
        foreach ($ev as [$t, , $f]) {
            Carbon::setTestNow($t);
            $alur->periksaSla();
            $f();
        }
        Carbon::setTestNow();
        $alur->periksaSla();
        Notifikasi::where('created_at', '<', now()->subDays(3))->update(['dibaca' => true]);
        Pengguna::query()->update(['waktu_persetujuan' => null]);
    }
}
