<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Peran;
use App\Services\Audit;
use App\Services\Pelaku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function formMasuk()
    {
        return view('auth.masuk', ['demo' => config('app.env') !== 'production'
            ? Pengguna::with('peran')->orderBy('id')->get() : collect()]);
    }

    public function masuk(Request $request)
    {
        $data = $request->validate(['nomor_induk' => 'required|string|max:30', 'password' => 'required|string']);
        $kunci = Str::lower($data['nomor_induk']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            return back()->withErrors(['nomor_induk' => 'Terlalu banyak percobaan. Coba lagi dalam '.RateLimiter::availableIn($kunci).' detik.'])->onlyInput('nomor_induk');
        }
        $u = Pengguna::where('nomor_induk', strtoupper(trim($data['nomor_induk'])))->first();
        if (! $u || ! $u->aktif || ! Hash::check($data['password'], $u->password)) {
            RateLimiter::hit($kunci, 60);
            Audit::catat(new Pelaku(null, 'SYS', 'Tidak dikenal'), 'Percobaan masuk ditolak', strtoupper($data['nomor_induk']));

            return back()->withErrors(['nomor_induk' => 'Akses ditolak. Nomor induk atau kata sandi tidak valid, atau akun tidak aktif.'])->onlyInput('nomor_induk');
        }
        RateLimiter::clear($kunci);
        Auth::login($u, $request->boolean('ingat'));
        $request->session()->regenerate();
        $request->session()->put('peran', $u->peranUtama());
        Audit::catat(Pelaku::sebagai($u, $u->peranUtama()), 'Masuk ke sistem');

        return redirect()->intended(route('beranda'));
    }

    public function keluar(Request $request)
    {
        if ($request->user()) {
            Audit::catat($this->pelaku(), 'Keluar dari sistem');
        }
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('masuk');
    }

    public function formPersetujuan()
    {
        if ($this->saya()->waktu_persetujuan) {
            return redirect()->route('beranda');
        }

        return view('auth.persetujuan');
    }

    public function setuju(Request $request)
    {
        $request->validate(['setuju' => 'accepted'], ['setuju.accepted' => 'Centang persetujuan terlebih dahulu.']);
        $u = $this->saya();
        $u->forceFill(['waktu_persetujuan' => now()])->save();
        Audit::catat($this->pelaku(), 'Menyetujui pemrosesan data pribadi');

        return redirect()->route('beranda');
    }

    public function gantiPeran(Request $request)
    {
        $kode = $request->validate(['peran' => 'required|in:P,PG,UN,PM'])['peran'];
        abort_unless($this->saya()->punyaPeran($kode), 403);
        $request->session()->put('peran', $kode);
        Audit::catat(Pelaku::sebagai($this->saya(), $kode), 'Ganti peran aktif menjadi '.Peran::nama($kode));

        return redirect()->route('beranda');
    }

    public function formSandi()
    {
        return view('akun.sandi');
    }

    public function simpanSandi(Request $request)
    {
        $request->validate([
            'sandi_lama' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ], [], ['sandi_lama' => 'kata sandi lama', 'password' => 'kata sandi baru']);
        $this->saya()->forceFill(['password' => $request->password])->save();
        Audit::catat($this->pelaku(), 'Ganti kata sandi');

        return back()->with('ok', 'Kata sandi berhasil diganti.');
    }
}
