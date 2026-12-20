<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveiKepuasan extends Model
{
    protected $table = 'survei_kepuasan';

    protected $primaryKey = 'aspirasi_id';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = ['aspirasi_id', 'skor', 'komentar', 'waktu'];

    protected function casts(): array
    {
        return ['waktu' => 'datetime'];
    }
}
