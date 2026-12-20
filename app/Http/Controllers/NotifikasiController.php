<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Services\AksesAspirasi;

class NotifikasiController extends Controller
{
    public function index()
    {
        return view('notifikasi.index', ['daftar' => Notifikasi::where('pengguna_id', $this->saya()->id)->latest('id')->paginate(40)]);
    }

    public function buka(Notifikasi $notifikasi)
    {
        abort_unless($notifikasi->pengguna_id === $this->saya()->id, 403);
        $notifikasi->update(['dibaca' => true]);
        $a = $notifikasi->aspirasi;
        if ($a && AksesAspirasi::bolehLihat($this->saya(), $this->peran(), $a)) {
            return redirect()->route('aspirasi.show', $a);
        }

        return redirect()->route('notifikasi')->with('info', 'Ganti ke peran yang sesuai untuk membuka tiket ini.');
    }

    public function bacaSemua()
    {
        Notifikasi::where('pengguna_id', $this->saya()->id)->update(['dibaca' => true]);

        return back();
    }
}
