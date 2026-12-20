<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    protected $table = 'pengguna';

    protected $fillable = ['nomor_induk', 'nama', 'email', 'password', 'kelompok', 'jabatan', 'unit_id', 'aktif', 'waktu_persetujuan'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'aktif' => 'boolean', 'waktu_persetujuan' => 'datetime'];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function peran(): BelongsToMany
    {
        return $this->belongsToMany(Peran::class, 'pengguna_peran');
    }

    /** @return string[] kode peran: P, PG, UN, PM */
    public function kodePeran(): array
    {
        return $this->peran->pluck('kode')->sortBy(fn ($k) => array_search($k, Peran::URUTAN))->values()->all();
    }

    public function punyaPeran(string $kode): bool
    {
        return in_array($kode, $this->kodePeran(), true);
    }

    public function peranUtama(): string
    {
        foreach (['PM', 'PG', 'UN'] as $k) {
            if ($this->punyaPeran($k)) {
                return $k;
            }
        }

        return 'P';
    }

    public function getKelompokLabelAttribute(): string
    {
        return $this->kelompok === 'guru' ? 'Guru' : 'Pegawai';
    }
}
