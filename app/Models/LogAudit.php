<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/** Jejak audit: hanya boleh ditambah, tidak dapat diubah atau dihapus (KNF-04). */
class LogAudit extends Model
{
    protected $table = 'log_audit';

    public $timestamps = false;

    protected $fillable = ['pengguna_id', 'label', 'peran', 'aksi', 'objek', 'ip', 'waktu'];

    protected function casts(): array
    {
        return ['waktu' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Jejak audit tidak dapat diubah.'));
        static::deleting(fn () => throw new LogicException('Jejak audit tidak dapat dihapus.'));
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class);
    }

    public function namaPelaku(): string
    {
        return $this->pengguna?->nama ?? ($this->label ?: 'Sistem');
    }
}
