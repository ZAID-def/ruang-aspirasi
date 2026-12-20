<?php

namespace App\Http\Middleware;

use App\Models\Aspirasi;
use App\Models\IdentitasPenyampai;
use App\Models\Notifikasi;
use App\Services\Audit;
use App\Services\Pelaku;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

/** Memastikan akun masih aktif, menetapkan peran aktif di sesi, dan berbagi data tata letak. */
class PeranAktif
{
    public function handle(Request $request, Closure $next)
    {
        $u = $request->user();
        if (! $u) {
            return $next($request);
        }
        if (! $u->aktif) {
            Audit::catat(new Pelaku($u, 'SYS'), 'Sesi diakhiri: akun nonaktif');
            Auth::logout();
            $request->session()->invalidate();

            return redirect()->route('masuk')->withErrors(['nomor_induk' => 'Akun Anda tidak aktif.']);
        }
        $u->loadMissing('peran', 'unit');
        $peran = $request->session()->get('peran');
        if (! $peran || ! $u->punyaPeran($peran)) {
            $peran = $u->peranUtama();
            $request->session()->put('peran', $peran);
        }
        View::share('saya', $u);
        View::share('peran', $peran);
        View::share('jumlahNotif', Notifikasi::where('pengguna_id', $u->id)->where('dibaca', false)->count());

        View::share('hitung', match ($peran) {
            'PG' => ['antrean' => Aspirasi::where('status', 'Diajukan')->whereHas('subkategori', fn ($q) => $q->where('sensitif', false))->count()],
            'UN' => ['unit' => Aspirasi::where('unit_id', $u->unit_id)->whereIn('status', ['Ditugaskan', 'Diproses', 'Dieskalasi'])->count()],
            'PM' => ['eskalasi' => Aspirasi::whereIn('status', ['Dieskalasi', 'Menunggu Keputusan'])->count()
                + Aspirasi::whereHas('unit', fn ($q) => $q->where('kode', 'PIM'))->whereIn('status', ['Diajukan', 'Ditugaskan'])->count()],
            default => ['aspirasi.saya' => Aspirasi::whereIn('id', IdentitasPenyampai::where('pengguna_id', $u->id)->select('aspirasi_id'))
                ->whereIn('status', ['Perlu Klarifikasi', 'Selesai'])->count()],
        });

        return $next($request);
    }
}
