<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    /** Nilai opsi dropdown untuk isian manual. */
    public const LAINNYA = '__lainnya__';

    protected $table = 'lokasi';

    protected $fillable = ['nama', 'urutan', 'aktif'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public static function pilihan()
    {
        return static::where('aktif', true)->orderBy('urutan')->orderBy('nama')->pluck('nama');
    }
}
