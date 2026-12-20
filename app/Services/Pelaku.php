<?php

namespace App\Services;

use App\Models\Aspirasi;
use App\Models\Pengguna;

/** Siapa yang melakukan aksi: pengguna dengan peran aktif, penyampai anonim, atau sistem. */
final class Pelaku
{
    public function __construct(
        public readonly ?Pengguna $pengguna,
        public readonly string $peran,
        public readonly ?string $label = null,
    ) {}

    public static function sistem(): self
    {
        return new self(null, 'SYS', 'Sistem');
    }

    public static function sebagai(Pengguna $p, string $peran): self
    {
        return new self($p, $peran);
    }

    /** Penyampai yang memilih mode anonim tidak dicatat sebagai individu. */
    public static function penyampai(Pengguna $p, Aspirasi $a): self
    {
        return $a->anonim ? new self(null, 'P', 'Penyampai anonim') : new self($p, 'P');
    }

    public function id(): ?int
    {
        return $this->pengguna?->id;
    }
}
