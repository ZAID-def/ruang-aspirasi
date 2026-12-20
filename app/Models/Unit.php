<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unit extends Model
{
    protected $table = 'unit';

    protected $fillable = ['kode', 'nama', 'koordinator_id'];

    public function koordinator(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'koordinator_id');
    }

    public function anggota(): HasMany
    {
        return $this->hasMany(Pengguna::class);
    }

    public static function pimpinan(): self
    {
        return static::where('kode', 'PIM')->firstOrFail();
    }
}
