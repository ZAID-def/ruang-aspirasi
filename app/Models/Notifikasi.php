<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    protected $fillable = ['pengguna_id', 'aspirasi_id', 'pesan', 'dibaca'];

    protected function casts(): array
    {
        return ['dibaca' => 'boolean'];
    }

    public function aspirasi(): BelongsTo
    {
        return $this->belongsTo(Aspirasi::class);
    }
}
