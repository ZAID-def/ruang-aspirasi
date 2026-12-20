<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $fillable = ['kode', 'nama'];

    public function subkategori(): HasMany
    {
        return $this->hasMany(Subkategori::class)->orderBy('kode');
    }
}
