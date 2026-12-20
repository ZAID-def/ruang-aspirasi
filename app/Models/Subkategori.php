<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subkategori extends Model
{
    protected $table = 'subkategori';

    protected $fillable = ['kode', 'kategori_id', 'nama', 'unit_default_id', 'urgensi_default', 'sensitif', 'keselamatan', 'aktif'];

    protected function casts(): array
    {
        return ['sensitif' => 'boolean', 'keselamatan' => 'boolean', 'aktif' => 'boolean'];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function unitDefault(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_default_id');
    }

    /** Urgensi awal: subkategori keselamatan selalu Tinggi (KF-06). */
    public function urgensiAwal(): string
    {
        return $this->keselamatan ? 'Tinggi' : $this->urgensi_default;
    }
}
