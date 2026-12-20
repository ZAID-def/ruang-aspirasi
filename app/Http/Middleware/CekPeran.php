<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Membatasi rute menurut peran aktif (RBAC, Tabel III.8). */
class CekPeran
{
    public function handle(Request $request, Closure $next, string ...$izin)
    {
        $peran = $request->session()->get('peran');
        abort_unless(in_array($peran, $izin, true) && $request->user()?->punyaPeran($peran), 403, 'Akses ditolak sesuai matriks hak akses.');

        return $next($request);
    }
}
