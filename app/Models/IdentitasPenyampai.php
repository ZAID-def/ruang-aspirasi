<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IdentitasPenyampai extends Model
{
    protected $table = 'identitas_penyampai';

    protected $primaryKey = 'aspirasi_id';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = ['aspirasi_id', 'pengguna_id'];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class);
    }
}
