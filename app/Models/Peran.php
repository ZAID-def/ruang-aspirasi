<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peran extends Model
{
    public const URUTAN = ['P', 'PG', 'UN', 'PM'];

    public const NAMA = [
        'P' => 'Penyampai', 'PG' => 'Pengelola Aspirasi', 'UN' => 'Unit Penanggung Jawab',
        'PM' => 'Pimpinan', 'SYS' => 'Sistem',
    ];

    protected $table = 'peran';

    public $timestamps = false;

    protected $fillable = ['kode', 'nama_peran'];

    public static function nama(?string $kode): string
    {
        return self::NAMA[$kode] ?? '—';
    }
}
