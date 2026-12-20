<?php

namespace App\Services;

use App\Models\Aspirasi;
use App\Models\AturanSla;
use App\Models\IdentitasPenyampai;
use App\Models\Lampiran;
use App\Models\Notifikasi;
use App\Models\Pengguna;
use App\Models\RiwayatStatus;
use App\Models\Subkategori;
use App\Models\SurveiKepuasan;
use App\Models\TindakLanjut;
use App\Models\Unit;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Proses bisnis to-be pengelolaan aspirasi (Subbab III.3.4 E, Tabel III.11).
 * Setiap perubahan status mencatat riwayat, jejak audit, dan notifikasi.
 */
class AlurAspirasi
{
    private const PESAN = [
        'Diverifikasi' => 'telah diverifikasi',
        'Ditolak' => 'ditolak. Lihat alasannya pada detail tiket',
        'Ditugaskan' => 'telah ditugaskan ke unit penanggung jawab',
        'Diproses' => 'sedang ditindaklanjuti',
        'Perlu Klarifikasi' => 'memerlukan klarifikasi dari Anda',
        'Menunggu Keputusan' => 'menunggu keputusan pimpinan',
        'Dieskalasi' => 'melewati tenggat SLA dan dieskalasi ke pimpinan',
        'Selesai' => 'selesai ditindaklanjuti. Mohon konfirmasi dan isi survei kepuasan',
        'Ditutup' => 'telah ditutup',
    ];

    public function __construct(private JamKerja $jam, private PenyimpananBerkas $berkas) {}

    /* ---------- pembantu ---------- */

    private function ubahStatus(Aspirasi $a, string $baru, Pelaku $pelaku, ?string $catatan = null): void
    {
        $lama = $a->status;
        $a->status = $baru;
        $a->save();
        RiwayatStatus::create([
            'aspirasi_id' => $a->id, 'status_lama' => $lama,
            'status_baru' => $baru, 'pelaku_peran' => $pelaku->peran, 'pelaku_id' => $pelaku->id(),
            'catatan' => $catatan, 'waktu' => now(),
        ]);
        Audit::catat($pelaku, 'Ubah status '.$lama.' → '.$baru, $a->kode_tiket);
        if ($pelaku->peran !== 'P' && isset(self::PESAN[$baru])) {
            $this->beriTahu([AksesAspirasi::pemilikId($a)], $a, "Aspirasi {$a->kode_tiket} ".self::PESAN[$baru].'.');
        }
    }

    private function beriTahu(iterable $ids, ?Aspirasi $a, string $pesan, ?int $kecuali = null): void
    {
        foreach (collect($ids)->filter()->unique() as $id) {
            if ($id !== $kecuali) {
                Notifikasi::create(['pengguna_id' => $id, 'aspirasi_id' => $a?->id, 'pesan' => mb_strimwidth($pesan, 0, 250, '…')]);
            }
        }
    }

    /** @return Collection<int,int> id pengguna dengan peran tertentu (opsional: unit tertentu) */
    private function idPeran(string $kode, ?int $unitId = null): Collection
    {
        return Pengguna::where('aktif', true)
            ->whereHas('peran', fn ($q) => $q->where('kode', $kode))
            ->when($unitId, fn ($q) => $q->where('unit_id', $unitId))
            ->pluck('id');
    }

    private function anggotaUnit(?Unit $unit): Collection
    {
        if (! $unit) {
            return collect();
        }

        return $unit->kode === 'PIM' ? $this->idPeran('PM') : $this->idPeran('UN', $unit->id);
    }

    private function tenggatVerifikasi(string $urgensi)
    {
        $s = AturanSla::untuk($urgensi);

        return $this->jam->tambah(now(), $s->batas_verifikasi, $s->satuan_verifikasi);
    }

    private function tenggatPenyelesaian(string $urgensi)
    {
        $s = AturanSla::untuk($urgensi);

        return $this->jam->tambah(now(), $s->batas_penyelesaian, $s->satuan_penyelesaian);
    }

    private function pastikan(Aspirasi $a, array $status): void
    {
        if (! in_array($a->status, $status, true)) {
            throw ValidationException::withMessages(['status' => "Aksi tidak dapat dilakukan pada status {$a->status}."]);
        }
    }

    /* ---------- penyampai ---------- */

    /** @param UploadedFile[] $lampiran */
    public function ajukan(Pengguna $p, array $d, array $lampiran = []): Aspirasi
    {
        return DB::transaction(function () use ($p, $d, $lampiran) {
            $sub = Subkategori::with('unitDefault')->findOrFail($d['subkategori_id']);
            $urg = $sub->urgensiAwal();
            $a = new Aspirasi([
                'kode_tiket' => 'TMP-'.uniqid(), 'subkategori_id' => $sub->id, 'judul' => $d['judul'],
                'deskripsi' => $d['deskripsi'], 'lokasi' => $d['lokasi'], 'urgensi' => $urg, 'status' => 'Diajukan',
                'anonim' => (bool) ($d['anonim'] ?? false),
                'unit_id' => $sub->sensitif ? Unit::pimpinan()->id : null,
                'tenggat' => $this->tenggatVerifikasi($urg),
            ]);
            $a->save();
            $a->kode_tiket = 'ASP-'.now()->format('ym').'-'.str_pad((string) $a->id, 4, '0', STR_PAD_LEFT);
            $a->save();
            IdentitasPenyampai::create(['aspirasi_id' => $a->id, 'pengguna_id' => $p->id]);
            foreach ($lampiran as $f) {
                Lampiran::create(['aspirasi_id' => $a->id] + $this->berkas->simpan($f, 'lampiran'));
            }
            $pelaku = Pelaku::penyampai($p, $a);
            RiwayatStatus::create(['aspirasi_id' => $a->id, 'status_lama' => null, 'status_baru' => 'Diajukan', 'pelaku_peran' => 'P',
                'pelaku_id' => $pelaku->id(), 'catatan' => 'Aspirasi dikirim'.($a->anonim ? ' dengan mode anonim' : ''), 'waktu' => now()]);
            Audit::catat($pelaku, 'Ajukan aspirasi', $a->kode_tiket);
            $this->beriTahu([$p->id], $a, "Aspirasi {$a->kode_tiket} diterima dan menunggu verifikasi.");
            $this->beriTahu($sub->sensitif ? $this->idPeran('PM') : $this->idPeran('PG'), $a, "Aspirasi baru {$a->kode_tiket} menunggu verifikasi.", $p->id);

            return $a;
        });
    }

    public function ubah(Pengguna $p, Aspirasi $a, array $d): void
    {
        $this->pastikan($a, ['Diajukan']);
        DB::transaction(function () use ($p, $a, $d) {
            $a->fill(['judul' => $d['judul'], 'deskripsi' => $d['deskripsi'], 'lokasi' => $d['lokasi']])->save();
            Audit::catat(Pelaku::penyampai($p, $a), 'Ubah isi aspirasi sebelum verifikasi', $a->kode_tiket);
        });
    }

    public function kirimKlarifikasi(Pengguna $p, Aspirasi $a, string $deskripsi): void
    {
        $this->pastikan($a, ['Perlu Klarifikasi']);
        DB::transaction(function () use ($p, $a, $deskripsi) {
            $a->deskripsi = $deskripsi;
            $a->tenggat = $this->tenggatVerifikasi($a->urgensi);
            $this->ubahStatus($a, 'Diajukan', Pelaku::penyampai($p, $a), 'Klarifikasi dikirim penyampai');
            $this->beriTahu($a->sensitif() ? $this->idPeran('PM') : $this->idPeran('PG'), $a, "{$a->kode_tiket} sudah diklarifikasi dan menunggu verifikasi.");
        });
    }

    public function konfirmasi(Pengguna $p, Aspirasi $a, int $skor, ?string $komentar): void
    {
        $this->pastikan($a, ['Selesai']);
        DB::transaction(function () use ($p, $a, $skor, $komentar) {
            SurveiKepuasan::create(['aspirasi_id' => $a->id, 'skor' => $skor, 'komentar' => $komentar, 'waktu' => now()]);
            $a->waktu_ditutup = now();
            $a->tenggat = null;
            $this->ubahStatus($a, 'Ditutup', Pelaku::penyampai($p, $a), "Dikonfirmasi penyampai · kepuasan {$skor}/5");
            $this->beriTahu($this->anggotaUnit($a->unit), $a, "{$a->kode_tiket} ditutup dengan skor kepuasan {$skor}/5.");
        });
    }

    public function bukaKembali(Pengguna $p, Aspirasi $a, string $alasan): void
    {
        $this->pastikan($a, ['Selesai']);
        if ($a->waktu_selesai && now()->greaterThan($a->waktu_selesai->copy()->addDays(config('aspirasi.hari_konfirmasi')))) {
            throw ValidationException::withMessages(['alasan' => 'Batas waktu pembukaan kembali sudah lewat.']);
        }
        DB::transaction(function () use ($p, $a, $alasan) {
            $a->waktu_selesai = null;
            $a->tenggat = $this->tenggatPenyelesaian($a->urgensi);
            $this->ubahStatus($a, 'Diproses', Pelaku::penyampai($p, $a), 'Dibuka kembali: '.$alasan);
            $this->beriTahu($this->anggotaUnit($a->unit), $a, "{$a->kode_tiket} dibuka kembali oleh penyampai.");
        });
    }

    /* ---------- pengelola aspirasi / pimpinan ---------- */

    public function verifikasi(Pelaku $pl, Aspirasi $a, int $subkategoriId, ?string $urgensi): void
    {
        $this->pastikan($a, ['Diajukan']);
        DB::transaction(function () use ($pl, $a, $subkategoriId, $urgensi) {
            $sub = Subkategori::findOrFail($subkategoriId);
            $a->subkategori_id = $sub->id;
            $a->setRelation('subkategori', $sub);
            $a->urgensi = $sub->keselamatan ? 'Tinggi' : ($urgensi ?: $a->urgensi);
            $a->waktu_diverifikasi = now();
            $a->tenggat = $this->tenggatPenyelesaian($a->urgensi);
            $this->ubahStatus($a, 'Diverifikasi', $pl, "Diklasifikasi {$sub->kode} · urgensi {$a->urgensi}");
            if ($sub->sensitif) {
                $this->tugaskan($pl, $a, Unit::pimpinan()->id, 'Subkategori sensitif diteruskan langsung ke Pimpinan');
            }
        });
    }

    public function mintaKlarifikasi(Pelaku $pl, Aspirasi $a, string $catatan): void
    {
        $this->pastikan($a, ['Diajukan']);
        DB::transaction(fn () => $this->ubahStatus($a, 'Perlu Klarifikasi', $pl, $catatan));
    }

    public function tolak(Pelaku $pl, Aspirasi $a, string $alasan): void
    {
        $this->pastikan($a, ['Diajukan', 'Dieskalasi', 'Menunggu Keputusan']);
        if (trim($alasan) === '') {
            throw ValidationException::withMessages(['catatan' => 'Alasan penolakan wajib diisi.']);
        }
        DB::transaction(function () use ($pl, $a, $alasan) {
            $a->tenggat = null;
            $this->ubahStatus($a, 'Ditolak', $pl, $alasan);
        });
    }

    public function tugaskan(Pelaku $pl, Aspirasi $a, int $unitId, ?string $catatan = null): void
    {
        $this->pastikan($a, ['Diverifikasi', 'Dieskalasi']);
        DB::transaction(function () use ($pl, $a, $unitId, $catatan) {
            $unit = Unit::findOrFail($unitId);
            $a->unit_id = $unit->id;
            $a->setRelation('unit', $unit);
            $this->ubahStatus($a, 'Ditugaskan', $pl, $catatan ?: 'Ditugaskan ke unit '.$unit->nama);
            $this->beriTahu($this->anggotaUnit($unit), $a, "Tugas baru {$a->kode_tiket}: {$a->judul}", $pl->id());
        });
    }

    public function tugaskanUlang(Pelaku $pl, Aspirasi $a, int $unitId, string $arahan): void
    {
        $this->pastikan($a, ['Dieskalasi']);
        DB::transaction(function () use ($pl, $a, $unitId, $arahan) {
            $a->waktu_diverifikasi ??= now();
            $a->tenggat = $this->tenggatPenyelesaian($a->urgensi);
            $this->tugaskan($pl, $a, $unitId, 'Arahan pimpinan: '.$arahan);
        });
    }

    public function setujui(Pelaku $pl, Aspirasi $a, ?string $catatan): void
    {
        $this->pastikan($a, ['Menunggu Keputusan']);
        DB::transaction(function () use ($pl, $a, $catatan) {
            $a->tenggat = $this->tenggatPenyelesaian($a->urgensi);
            $this->ubahStatus($a, 'Diproses', $pl, 'Keputusan pimpinan: disetujui'.($catatan ? '. '.$catatan : ''));
            $this->beriTahu($this->anggotaUnit($a->unit), $a, "Pimpinan menyetujui tindak lanjut {$a->kode_tiket}.");
        });
    }

    /* ---------- unit penanggung jawab ---------- */

    public function mulai(Pelaku $pl, Aspirasi $a): void
    {
        $this->pastikan($a, ['Ditugaskan']);
        DB::transaction(fn () => $this->ubahStatus($a, 'Diproses', $pl, 'Tindak lanjut dimulai'));
    }

    public function progres(Pelaku $pl, Aspirasi $a, string $catatan): void
    {
        $this->pastikan($a, ['Diproses', 'Dieskalasi']);
        DB::transaction(function () use ($pl, $a, $catatan) {
            TindakLanjut::create(['aspirasi_id' => $a->id, 'unit_id' => $a->unit_id, 'pengguna_id' => $pl->id(), 'jenis' => 'Progres', 'catatan' => $catatan, 'waktu' => now()]);
            Audit::catat($pl, 'Catat progres tindak lanjut', $a->kode_tiket);
            $this->beriTahu([AksesAspirasi::pemilikId($a)], $a, "Ada progres baru pada aspirasi {$a->kode_tiket}.");
        });
    }

    public function ajukanKeputusan(Pelaku $pl, Aspirasi $a, string $catatan): void
    {
        $this->pastikan($a, ['Diproses']);
        DB::transaction(function () use ($pl, $a, $catatan) {
            TindakLanjut::create(['aspirasi_id' => $a->id, 'unit_id' => $a->unit_id, 'pengguna_id' => $pl->id(), 'jenis' => 'Permintaan keputusan', 'catatan' => $catatan, 'waktu' => now()]);
            $this->ubahStatus($a, 'Menunggu Keputusan', $pl, $catatan);
            $this->beriTahu($this->idPeran('PM'), $a, "{$a->kode_tiket} menunggu keputusan pimpinan.");
        });
    }

    public function selesaikan(Pelaku $pl, Aspirasi $a, string $tanggapan, ?UploadedFile $bukti = null): void
    {
        $this->pastikan($a, ['Diproses', 'Dieskalasi']);
        DB::transaction(function () use ($pl, $a, $tanggapan, $bukti) {
            $b = $bukti ? $this->berkas->simpan($bukti, 'bukti') : null;
            TindakLanjut::create(['aspirasi_id' => $a->id, 'unit_id' => $a->unit_id, 'pengguna_id' => $pl->id(), 'jenis' => 'Penyelesaian',
                'catatan' => $tanggapan, 'bukti' => $b['path'] ?? null, 'bukti_nama' => $b['nama_berkas'] ?? null, 'waktu' => now()]);
            $a->waktu_selesai = now();
            $a->tenggat = null;
            $this->ubahStatus($a, 'Selesai', $pl, 'Tindak lanjut selesai, bukti dicatat');
        });
    }

    /* ---------- timer event (dijalankan terjadwal) ---------- */

    /** @return array{0:int,1:int} jumlah aspirasi yang dieskalasi dan ditutup otomatis */
    public function periksaSla(): array
    {
        $eskalasi = 0;
        $tutup = 0;
        Aspirasi::with(['unit', 'subkategori'])->whereIn('status', Aspirasi::AKTIF_SLA)->where('tenggat', '<', now())->get()
            ->each(function (Aspirasi $a) use (&$eskalasi) {
                DB::transaction(function () use ($a) {
                    $a->status_sebelum_eskalasi = $a->status;
                    $a->pernah_dieskalasi = true;
                    $this->ubahStatus($a, 'Dieskalasi', Pelaku::sistem(), 'Tenggat SLA terlampaui');
                    $this->beriTahu($this->idPeran('PM'), $a, "{$a->kode_tiket} melewati tenggat SLA dan masuk daftar eskalasi.");
                    if ($a->unit && $a->unit->kode !== 'PIM') {
                        $this->beriTahu($this->anggotaUnit($a->unit), $a, "{$a->kode_tiket} melewati tenggat SLA.");
                    }
                });
                $eskalasi++;
            });
        Aspirasi::with('unit')->where('status', 'Selesai')
            ->where('waktu_selesai', '<=', now()->subDays(config('aspirasi.hari_konfirmasi')))->get()
            ->each(function (Aspirasi $a) use (&$tutup) {
                DB::transaction(function () use ($a) {
                    $a->waktu_ditutup = now();
                    $this->ubahStatus($a, 'Ditutup', Pelaku::sistem(), 'Ditutup otomatis: tujuh hari tanpa tanggapan penyampai');
                });
                $tutup++;
            });

        return [$eskalasi, $tutup];
    }
}
