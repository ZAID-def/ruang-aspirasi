<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Kategori;
use App\Models\SurveiKepuasan;
use App\Models\Unit;
use App\Services\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Dashboard dan laporan evaluasi layanan (KF-12, KF-15). */
class DashboardController extends Controller
{
    private function data(Request $request): array
    {
        $periode = in_array($request->query('periode'), ['30', '90', '365', 'semua'], true) ? $request->query('periode') : '90';
        $q = Aspirasi::with(['subkategori.kategori', 'unit', 'survei']);
        if ($this->peran() === 'UN') {
            $q->where('unit_id', $this->saya()->unit_id);
        }
        if ($periode !== 'semua') {
            $q->where('created_at', '>=', now()->subDays((int) $periode));
        }

        return [$periode, $q->latest()->get()];
    }

    public static function ringkasan(Collection $a): array
    {
        $selesai = $a->whereIn('status', ['Selesai', 'Ditutup']);
        $tepat = $selesai->where('pernah_dieskalasi', false);
        $survei = $a->pluck('survei')->filter();
        $durasi = $selesai->filter(fn ($x) => $x->waktu_selesai)->map(fn ($x) => $x->created_at->diffInMinutes($x->waktu_selesai));

        return [
            'masuk' => $a->count(),
            'berjalan' => $a->whereIn('status', Aspirasi::TERBUKA)->count(),
            'selesai' => $selesai->count(),
            'tepat' => $tepat->count(),
            'capaian' => $selesai->count() ? round($tepat->count() / $selesai->count() * 100) : null,
            'eskalasi' => $a->where('status', 'Dieskalasi')->count(),
            'kepuasan' => $survei->count() ? round($survei->avg('skor'), 1) : null,
            'jumlahSurvei' => $survei->count(),
            'rerataMenit' => $durasi->count() ? (int) $durasi->avg() : null,
        ];
    }

    public function index(Request $request)
    {
        [$periode, $a] = $this->data($request);
        $perUnit = Unit::orderBy('id')->get()->map(function ($u) use ($a) {
            $x = $a->where('unit_id', $u->id);
            $s = $x->whereIn('status', ['Selesai', 'Ditutup']);
            $sv = $x->pluck('survei')->filter();

            return ['nama' => $u->nama, 'jumlah' => $x->count(),
                'capaian' => $s->count() ? round($s->where('pernah_dieskalasi', false)->count() / $s->count() * 100) : null,
                'kepuasan' => $sv->count() ? round($sv->avg('skor'), 1) : null];
        });

        return view('dashboard.index', [
            'periode' => $periode,
            'r' => self::ringkasan($a),
            'perKategori' => Kategori::orderBy('kode')->get()->map(fn ($k) => [$k->nama, $a->filter(fn ($x) => $x->subkategori->kategori_id === $k->id)->count()])
                ->filter(fn ($x) => $this->peran() !== 'UN' || $x[1] > 0)->values(),
            'perStatus' => collect(Aspirasi::STATUS)->map(fn ($s) => [$s, $a->where('status', $s)->count()])->filter(fn ($x) => $x[1] > 0)->values(),
            'perUnit' => $perUnit,
            'teratas' => $a->groupBy(fn ($x) => $x->subkategori->kode.' · '.$x->subkategori->nama)->map->count()->sortDesc()->take(5),
        ]);
    }

    public function csv(Request $request): StreamedResponse
    {
        [$periode, $a] = $this->data($request);
        Audit::catat($this->pelaku(), 'Ekspor laporan CSV', $a->count().' baris, periode '.$periode);

        return response()->streamDownload(function () use ($a) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['kode_tiket', 'waktu_dibuat', 'kategori', 'subkategori', 'urgensi', 'status', 'unit', 'pernah_dieskalasi', 'waktu_selesai', 'skor_kepuasan'], ';');
            foreach ($a as $x) {
                fputcsv($out, [$x->kode_tiket, $x->created_at->format('Y-m-d H:i'), $x->subkategori->kategori->nama, $x->subkategori->kode.' '.$x->subkategori->nama,
                    $x->urgensi, $x->status, $x->unit?->nama, $x->pernah_dieskalasi ? 'ya' : 'tidak', $x->waktu_selesai?->format('Y-m-d H:i'), $x->survei?->skor], ';');
            }
            fclose($out);
        }, 'rekap-aspirasi-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function cetak(Request $request)
    {
        [$periode, $a] = $this->data($request);
        Audit::catat($this->pelaku(), 'Cetak laporan berkala', $a->count().' aspirasi, periode '.$periode);

        return view('dashboard.cetak', ['periode' => $periode, 'r' => self::ringkasan($a), 'a' => $a,
            'perKategori' => Kategori::orderBy('kode')->get()->map(fn ($k) => [$k->nama, $a->filter(fn ($x) => $x->subkategori->kategori_id === $k->id)->count()])]);
    }
}
