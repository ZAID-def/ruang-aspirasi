<?php

namespace App\Http\Controllers;

use App\Models\LogAudit;
use Illuminate\Http\Request;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $log = LogAudit::with('pengguna')
            ->when($q, fn ($b) => $b->where(fn ($w) => $w->where('aksi', 'like', "%$q%")->orWhere('objek', 'like', "%$q%")->orWhere('label', 'like', "%$q%")
                ->orWhereHas('pengguna', fn ($p) => $p->where('nama', 'like', "%$q%"))))
            ->orderByDesc('waktu')->orderByDesc('id')->paginate(50)->withQueryString();

        return view('audit.index', compact('log', 'q'));
    }
}
