<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Aspirasi extends Model
{
    public const STATUS = ['Diajukan', 'Perlu Klarifikasi', 'Diverifikasi', 'Ditolak', 'Ditugaskan',
        'Diproses', 'Menunggu Keputusan', 'Dieskalasi', 'Selesai', 'Ditutup'];

    /** Status yang tenggat SLA-nya berjalan (diawasi timer event). */
    public const AKTIF_SLA = ['Diajukan', 'Diverifikasi', 'Ditugaskan', 'Diproses'];

    public const TERBUKA = ['Diajukan', 'Perlu Klarifikasi', 'Diverifikasi', 'Ditugaskan', 'Diproses', 'Menunggu Keputusan', 'Dieskalasi'];

    public const UNIT_TERLIHAT = ['Ditugaskan', 'Diproses', 'Menunggu Keputusan', 'Dieskalasi', 'Selesai', 'Ditutup'];

    protected $table = 'aspirasi';

    protected $fillable = ['kode_tiket', 'subkategori_id', 'judul', 'deskripsi', 'lokasi', 'urgensi', 'status', 'anonim',
        'unit_id', 'tenggat', 'status_sebelum_eskalasi', 'pernah_dieskalasi', 'waktu_diverifikasi', 'waktu_selesai', 'waktu_ditutup'];

    protected function casts(): array
    {
        return [
            'anonim' => 'boolean', 'pernah_dieskalasi' => 'boolean', 'tenggat' => 'datetime',
            'waktu_diverifikasi' => 'datetime', 'waktu_selesai' => 'datetime', 'waktu_ditutup' => 'datetime',
        ];
    }

    public function subkategori(): BelongsTo
    {
        return $this->belongsTo(Subkategori::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    /** Hanya dibaca oleh layanan sistem (AksesAspirasi / AlurAspirasi), tidak ditampilkan langsung. */
    public function identitas(): HasOne
    {
        return $this->hasOne(IdentitasPenyampai::class);
    }

    public function lampiran(): HasMany
    {
        return $this->hasMany(Lampiran::class);
    }

    public function tindakLanjut(): HasMany
    {
        return $this->hasMany(TindakLanjut::class)->orderBy('waktu');
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatStatus::class)->orderByDesc('waktu')->orderByDesc('id');
    }

    public function survei(): HasOne
    {
        return $this->hasOne(SurveiKepuasan::class);
    }

    public function sensitif(): bool
    {
        return (bool) $this->subkategori?->sensitif;
    }

    public function terlambat(): bool
    {
        return $this->status === 'Dieskalasi'
            || (in_array($this->status, self::AKTIF_SLA, true) && $this->tenggat && now()->greaterThan($this->tenggat));
    }

    public function catatanTerakhir(string $status): ?string
    {
        return $this->riwayat->firstWhere('status_baru', $status)?->catatan;
    }
}
