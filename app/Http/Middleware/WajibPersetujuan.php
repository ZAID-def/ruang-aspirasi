<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Persetujuan pemrosesan data pada akses pertama (KF-01, UU PDP). */
class WajibPersetujuan
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user() && ! $request->user()->waktu_persetujuan) {
            return redirect()->route('persetujuan');
        }

        return $next($request);
    }
}
