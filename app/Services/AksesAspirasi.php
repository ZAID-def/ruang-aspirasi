<?php

namespace App\Services;

use App\Models\Aspirasi;
use App\Models\IdentitasPenyampai;
use App\Models\Pengguna;
use Illuminate\Database\Eloquent\Builder;

/**
 * Kontrol akses berbasis peran sesuai matriks hak akses (Tabel III.8).
 * Satu-satunya tempat yang membaca relasi aspirasi ↔ penyampai untuk tampilan.
 */
class AksesAspirasi
{
    public static function pemilikId(Aspirasi $a): ?int
    {
        return IdentitasPenyampai::where('aspirasi_id', $a->id)->value('pengguna_id');
    }

    public static function milik(Pengguna $u, Aspirasi $a): bool
    {
        return self::pemilikId($a) === $u->id;
    }

    private static function unitPimpinan(Aspirasi $a): bool
    {
        return $a->unit?->kode === 'PIM';
    }

    /** Query aspirasi yang boleh dibaca oleh peran aktif. */
    public static function terlihat(Pengguna $u, string $peran): Builder
    {
        $q = Aspirasi::query()->with(['subkategori.kategori', 'unit']);

        return match ($peran) {
            'P' => $q->whereIn('id', IdentitasPenyampai::where('pengguna_id', $u->id)->select('aspirasi_id')),
            'UN' => $q->where('unit_id', $u->unit_id)->whereIn('status', Aspirasi::UNIT_TERLIHAT),
            'PG', 'PM' => $q,
            default => $q->whereRaw('1 = 0'),
        };
    }

    public static function bolehLihat(Pengguna $u, string $peran, Aspirasi $a): bool
    {
        return match ($peran) {
            'P' => self::milik($u, $a),
            'UN' => $u->unit_id && $a->unit_id === $u->unit_id && in_array($a->status, Aspirasi::UNIT_TERLIHAT, true),
            'PG', 'PM' => true,
            default => false,
        };
    }

    /**
     * Teks penyampai yang ditampilkan untuk peran aktif.
     * Mode anonim: tidak terbaca oleh peran mana pun (KNF-02).
     *
     * @return array{teks: string, terlihat: bool}
     */
    public static function identitas(Pengguna $u, string $peran, Aspirasi $a): array
    {
        if ($peran === 'P') {
            return ['teks' => 'Anda'.($a->anonim ? ' (dikirim anonim)' : ''), 'terlihat' => false];
        }
        if ($a->anonim) {
            return ['teks' => 'Anonim — identitas dilindungi', 'terlihat' => false];
        }
        if ($a->sensitif() && $peran !== 'PM') {
            return ['teks' => 'Disembunyikan (subkategori sensitif)', 'terlihat' => false];
        }
        if ($peran === 'UN' && $a->unit_id !== $u->unit_id) {
            return ['teks' => 'Disembunyikan', 'terlihat' => false];
        }
        $p = Pengguna::find(self::pemilikId($a));

        return ['teks' => $p ? "{$p->nama} · {$p->kelompok_label}" : '—', 'terlihat' => (bool) $p];
    }

    /** Apakah peran aktif boleh menjalankan aksi tertentu pada aspirasi. */
    public static function boleh(string $aksi, Pengguna $u, string $peran, Aspirasi $a): bool
    {
        $s = $a->status;
        $pemilik = $peran === 'P' && self::milik($u, $a);
        $verifikator = ($peran === 'PG' && ! $a->sensitif()) || ($peran === 'PM' && self::unitPimpinan($a));
        $unit = ($peran === 'UN' && $u->unit_id && $a->unit_id === $u->unit_id) || ($peran === 'PM' && self::unitPimpinan($a));

        return match ($aksi) {
            'ubah' => $pemilik && $s === 'Diajukan',
            'kirim-klarifikasi' => $pemilik && $s === 'Perlu Klarifikasi',
            'konfirmasi', 'buka-kembali' => $pemilik && $s === 'Selesai',
            'verifikasi', 'minta-klarifikasi', 'tolak' => $verifikator && $s === 'Diajukan',
            'tugaskan' => $peran === 'PG' && ! $a->sensitif() && $s === 'Diverifikasi',
            'mulai' => $unit && $s === 'Ditugaskan',
            'progres', 'selesaikan' => $unit && in_array($s, ['Diproses', 'Dieskalasi'], true),
            'ajukan-keputusan' => $peran === 'UN' && $unit && $s === 'Diproses',
            'tugaskan-ulang', 'tolak-eskalasi' => $peran === 'PM' && $s === 'Dieskalasi' && ! self::unitPimpinan($a),
            'setujui', 'tolak-keputusan' => $peran === 'PM' && $s === 'Menunggu Keputusan',
            default => false,
        };
    }
}
