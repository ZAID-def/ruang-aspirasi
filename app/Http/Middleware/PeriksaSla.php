<?php

namespace App\Http\Middleware;

use App\Services\AlurAspirasi;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Cadangan bila penjadwal (cron) belum dipasang: pemeriksaan SLA dijalankan
 * paling sering sekali per menit saat ada pengguna yang membuka aplikasi.
 */
class PeriksaSla
{
    public function handle(Request $request, Closure $next)
    {
        try {
            if (Cache::add('aspirasi:periksa-sla', 1, 60)) {
                app(AlurAspirasi::class)->periksaSla();
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return $next($request);
    }
}
