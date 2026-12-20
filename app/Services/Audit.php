<?php

namespace App\Services;

use App\Models\LogAudit;

class Audit
{
    public static function catat(Pelaku $pelaku, string $aksi, ?string $objek = null): void
    {
        LogAudit::create([
            'pengguna_id' => $pelaku->id(),
            'label' => $pelaku->pengguna ? null : $pelaku->label,
            'peran' => $pelaku->peran,
            'aksi' => $aksi,
            'objek' => $objek ?? '—',
            'ip' => app()->runningInConsole() ? null : request()->ip(),
            'waktu' => now(),
        ]);
    }
}
