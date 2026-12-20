<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AturanSla extends Model
{
    protected $table = 'aturan_sla';

    protected $fillable = ['urgensi', 'batas_verifikasi', 'satuan_verifikasi', 'batas_penyelesaian', 'satuan_penyelesaian', 'diubah_oleh'];

    public static function untuk(string $urgensi): self
    {
        return static::where('urgensi', $urgensi)->firstOrFail();
    }

    public function labelVerifikasi(): string
    {
        return $this->batas_verifikasi.' '.$this->satuan_verifikasi.' kerja';
    }

    public function labelPenyelesaian(): string
    {
        return $this->batas_penyelesaian.' '.$this->satuan_penyelesaian.' kerja';
    }
}
