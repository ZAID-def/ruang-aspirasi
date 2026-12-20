<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\AturanSla;
use App\Models\Kategori;
use App\Models\Lampiran;
use App\Models\Lokasi;
use App\Models\TindakLanjut;
use App\Models\Unit;
use App\Services\AksesAspirasi;
use App\Services\AlurAspirasi;
use App\Services\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AspirasiController extends Controller
{
    public function __construct(private AlurAspirasi $alur) {}

    public function beranda()
    {
        return match ($this->peran()) {
            'PG' => redirect()->route('antrean'),
            'UN' => redirect()->route('unit'),
            'PM' => redirect()->route('dashboard'),
            default => redirect()->route('penyampai.beranda'),
        };
    }

    /* ---------- penyampai ---------- */

    public function berandaPenyampai()
    {
        $milik = AksesAspirasi::terlihat($this->saya(), 'P')->latest()->get();

        return view('penyampai.beranda', [
            'milik' => $milik,
            'perlu' => $milik->whereIn('status', ['Perlu Klarifikasi', 'Selesai']),
        ]);
    }

    public function create()
    {
        return view('penyampai.ajukan', [
            'kategori' => Kategori::with(['subkategori' => fn ($q) => $q->where('aktif', true)->with('unitDefault')])->orderBy('kode')->get(),
            'sla' => AturanSla::all()->keyBy('urgensi'),
        ]);
    }

    /** Aturan validasi dropdown lokasi + isian manual "Lainnya". */
    private function aturanLokasi(): array
    {
        return [
            'lokasi_pilihan' => ['required', 'string', 'max:150', function ($attr, $v, $fail) {
                if ($v !== Lokasi::LAINNYA && ! Lokasi::where('nama', $v)->where('aktif', true)->exists()) {
                    $fail('Lokasi yang dipilih tidak tersedia.');
                }
            }],
            'lokasi_lain' => 'required_if:lokasi_pilihan,'.Lokasi::LAINNYA.'|nullable|string|min:3|max:150',
        ];
    }

    private const PESAN_LOKASI = [
        'lokasi_pilihan.required' => 'Lokasi wajib dipilih.',
        'lokasi_lain.required_if' => 'Tulis lokasinya bila memilih Lainnya.',
    ];

    /** Teks lokasi yang disimpan: nama dari daftar, atau isian manual bila "Lainnya". */
    private function teksLokasi(array $d): string
    {
        return $d['lokasi_pilihan'] === Lokasi::LAINNYA ? trim($d['lokasi_lain']) : $d['lokasi_pilihan'];
    }

    public function store(Request $request)
    {
        $d = $request->validate($this->aturanLokasi() + [
            'subkategori_id' => 'required|exists:subkategori,id',
            'judul' => 'required|string|min:5|max:100',
            'deskripsi' => 'required|string|min:20|max:3000',
            'anonim' => 'nullable|boolean',
            'lampiran' => 'nullable|array|max:'.config('aspirasi.maks_lampiran'),
            'lampiran.*' => 'file|mimes:jpg,jpeg,png,pdf|max:'.config('aspirasi.maks_ukuran_kb'),
        ], self::PESAN_LOKASI, ['subkategori_id' => 'subkategori', 'lampiran.*' => 'lampiran', 'lokasi_lain' => 'lokasi lainnya']);
        $a = $this->alur->ajukan($this->saya(), $d + ['lokasi' => $this->teksLokasi($d)], $request->file('lampiran', []));

        return redirect()->route('aspirasi.show', $a)->with('baru', true)
            ->with('ok', "Aspirasi terkirim dengan kode tiket {$a->kode_tiket}.");
    }

    public function milikSaya(Request $request)
    {
        $milik = AksesAspirasi::terlihat($this->saya(), 'P')->latest()->get();
        $tab = [
            'semua' => ['Semua', $milik],
            'berjalan' => ['Berjalan', $milik->whereIn('status', Aspirasi::TERBUKA)],
            'perlu' => ['Perlu tindakan', $milik->whereIn('status', ['Perlu Klarifikasi', 'Selesai'])],
            'tutup' => ['Ditutup atau ditolak', $milik->whereIn('status', ['Ditutup', 'Ditolak'])],
        ];

        return $this->daftar('Aspirasi saya', 'Riwayat status, tanggapan unit, konfirmasi, dan survei kepuasan.', $tab, $request);
    }

    /* ---------- daftar per peran ---------- */

    private function daftar(string $judul, string $sub, array $tab, Request $request, array $ekstra = [])
    {
        $aktif = array_key_exists($request->query('tab'), $tab) ? $request->query('tab') : array_key_first($tab);

        return view('aspirasi.daftar', compact('judul', 'sub', 'tab', 'aktif') + $ekstra);
    }

    public function antrean(Request $request)
    {
        $semua = Aspirasi::with(['subkategori.kategori', 'unit'])->latest()->get();
        $ns = fn ($a) => ! $a->sensitif();

        return $this->daftar('Antrean verifikasi', 'Verifikasi, klasifikasi, tetapkan urgensi, lalu tugaskan ke unit penanggung jawab.', [
            'verifikasi' => ['Perlu verifikasi', $semua->where('status', 'Diajukan')->filter($ns)],
            'tugaskan' => ['Siap ditugaskan', $semua->where('status', 'Diverifikasi')->filter($ns)],
            'klarifikasi' => ['Menunggu klarifikasi', $semua->where('status', 'Perlu Klarifikasi')],
            'eskalasi' => ['Dieskalasi', $semua->where('status', 'Dieskalasi')],
            'sensitif' => ['Sensitif · ditangani pimpinan', $semua->filter(fn ($a) => $a->sensitif() && in_array($a->status, Aspirasi::TERBUKA, true))],
        ], $request);
    }

    public function unit(Request $request)
    {
        $u = $this->saya();
        abort_unless($u->unit_id, 403, 'Akun Anda belum terhubung dengan unit.');
        $milik = AksesAspirasi::terlihat($u, 'UN')->latest()->get();

        return $this->daftar('Antrean unit '.$u->unit->nama, 'Tindak lanjuti aspirasi yang ditugaskan ke unit Anda dan catat bukti penyelesaiannya.', [
            'aktif' => ['Perlu ditindaklanjuti', $milik->whereIn('status', ['Ditugaskan', 'Diproses', 'Dieskalasi', 'Menunggu Keputusan'])],
            'riwayat' => ['Riwayat selesai', $milik->whereIn('status', ['Selesai', 'Ditutup'])],
        ], $request, ['cariKode' => true]);
    }

    public function cari(Request $request)
    {
        $kode = strtoupper(trim((string) $request->query('kode')));
        $a = Aspirasi::where('kode_tiket', $kode)->first();
        if ($a && AksesAspirasi::bolehLihat($this->saya(), $this->peran(), $a)) {
            return redirect()->route('aspirasi.show', $a);
        }
        Audit::catat($this->pelaku(), 'Akses tiket ditolak (di luar hak akses)', $kode ?: '—');

        return back()->withErrors(['kode' => $a ? 'Akses ditolak sesuai matriks hak akses.' : 'Kode tiket tidak ditemukan.']);
    }

    public function eskalasi(Request $request)
    {
        $semua = Aspirasi::with(['subkategori.kategori', 'unit'])->latest()->get();

        return $this->daftar('Eskalasi dan keputusan', 'Aspirasi yang melewati tenggat SLA, memerlukan keputusan kebijakan atau anggaran, dan subkategori sensitif.', [
            'eskalasi' => ['Melewati tenggat SLA', $semua->where('status', 'Dieskalasi')],
            'keputusan' => ['Menunggu keputusan', $semua->where('status', 'Menunggu Keputusan')],
            'pimpinan' => ['Ditangani pimpinan', $semua->filter(fn ($a) => $a->unit?->kode === 'PIM' && in_array($a->status, ['Diajukan', 'Ditugaskan', 'Diproses'], true))],
        ], $request);
    }

    public function semua(Request $request)
    {
        $f = $request->validate(['q' => 'nullable|string|max:100', 'status' => 'nullable|in:'.implode(',', Aspirasi::STATUS), 'kategori' => 'nullable|exists:kategori,kode']);
        $daftar = AksesAspirasi::terlihat($this->saya(), $this->peran())
            ->when($f['q'] ?? null, fn ($q, $v) => $q->where(fn ($w) => $w->where('kode_tiket', 'like', "%$v%")->orWhere('judul', 'like', "%$v%")->orWhere('lokasi', 'like', "%$v%")))
            ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($f['kategori'] ?? null, fn ($q, $v) => $q->whereHas('subkategori.kategori', fn ($k) => $k->where('kode', $v)))
            ->latest()->get();

        return view('aspirasi.daftar', [
            'judul' => 'Semua aspirasi', 'sub' => $daftar->count().' aspirasi sesuai filter.',
            'tab' => ['semua' => ['Hasil', $daftar]], 'aktif' => 'semua', 'filter' => $f,
            'kategori' => Kategori::orderBy('kode')->get(), 'tanpaTab' => true,
        ]);
    }

    /* ---------- detail dan aksi ---------- */

    public function show(Aspirasi $aspirasi)
    {
        $u = $this->saya();
        $peran = $this->peran();
        abort_unless(AksesAspirasi::bolehLihat($u, $peran, $aspirasi), 403, 'Akses ditolak sesuai matriks hak akses.');
        $aspirasi->load(['subkategori.kategori', 'unit', 'lampiran', 'tindakLanjut.unit', 'riwayat.pelaku', 'survei']);
        $identitas = AksesAspirasi::identitas($u, $peran, $aspirasi);
        if ($identitas['terlihat']) {
            Audit::catat($this->pelaku(), 'Baca identitas penyampai', $aspirasi->kode_tiket);
        }
        $boleh = fn (string $aksi) => AksesAspirasi::boleh($aksi, $u, $peran, $aspirasi);

        return view('aspirasi.detail', [
            'a' => $aspirasi, 'identitas' => $identitas, 'boleh' => $boleh,
            'kategori' => Kategori::with(['subkategori' => fn ($q) => $q->where('aktif', true)])->orderBy('kode')->get(),
            'unitList' => Unit::orderBy('id')->get(),
        ]);
    }

    public function aksi(Request $request, Aspirasi $aspirasi, string $aksi)
    {
        $u = $this->saya();
        $aspirasi->load(['subkategori', 'unit']);
        abort_unless(AksesAspirasi::boleh($aksi, $u, $this->peran(), $aspirasi), 403, 'Akses ditolak sesuai matriks hak akses.');
        $pl = $this->pelaku();
        $teks = fn (string $f, string $label, bool $wajib = true) => $request->validate(
            [$f => ($wajib ? 'required' : 'nullable').'|string|max:2000'], [], [$f => $label])[$f] ?? null;

        $pesan = match ($aksi) {
            'ubah' => (function () use ($request, $u, $aspirasi) {
                $d = $request->validate($this->aturanLokasi() + ['judul' => 'required|string|min:5|max:100', 'deskripsi' => 'required|string|min:20|max:3000'],
                    self::PESAN_LOKASI, ['lokasi_lain' => 'lokasi lainnya']);
                $this->alur->ubah($u, $aspirasi, $d + ['lokasi' => $this->teksLokasi($d)]);

                return 'Perubahan disimpan.';
            })(),
            'kirim-klarifikasi' => (function () use ($request, $u, $aspirasi) {
                $d = $request->validate(['deskripsi' => 'required|string|min:20|max:3000']);
                $this->alur->kirimKlarifikasi($u, $aspirasi, $d['deskripsi']);

                return 'Klarifikasi dikirim. Aspirasi kembali menunggu verifikasi.';
            })(),
            'konfirmasi' => (function () use ($request, $u, $aspirasi) {
                $d = $request->validate(['skor' => 'required|integer|between:1,5', 'komentar' => 'nullable|string|max:1000'], ['skor.required' => 'Pilih skor kepuasan 1 sampai 5.']);
                $this->alur->konfirmasi($u, $aspirasi, (int) $d['skor'], $d['komentar'] ?? null);

                return 'Terima kasih. Aspirasi ditutup.';
            })(),
            'buka-kembali' => (function () use ($teks, $u, $aspirasi) {
                $this->alur->bukaKembali($u, $aspirasi, $teks('alasan', 'alasan pembukaan kembali'));

                return 'Aspirasi dibuka kembali dan dikembalikan ke unit.';
            })(),
            'verifikasi' => (function () use ($request, $pl, $aspirasi) {
                $d = $request->validate(['subkategori_id' => 'required|exists:subkategori,id', 'urgensi' => 'nullable|in:Tinggi,Sedang,Rendah']);
                $this->alur->verifikasi($pl, $aspirasi, (int) $d['subkategori_id'], $d['urgensi'] ?? null);

                return $aspirasi->status === 'Ditugaskan' ? 'Diverifikasi dan diteruskan ke Pimpinan (subkategori sensitif).' : 'Aspirasi diverifikasi.';
            })(),
            'minta-klarifikasi' => (function () use ($teks, $pl, $aspirasi) {
                $this->alur->mintaKlarifikasi($pl, $aspirasi, $teks('catatan', 'catatan klarifikasi'));

                return 'Permintaan klarifikasi dikirim ke penyampai.';
            })(),
            'tolak', 'tolak-eskalasi', 'tolak-keputusan' => (function () use ($request, $pl, $aspirasi) {
                $request->validate(['catatan' => 'required|string|max:2000'], ['catatan.required' => 'Alasan penolakan wajib diisi. Aspirasi tidak disimpan sebagai Ditolak.']);
                $this->alur->tolak($pl, $aspirasi, $request->catatan);

                return 'Aspirasi ditolak dan penyampai diberi tahu.';
            })(),
            'tugaskan' => (function () use ($request, $pl, $aspirasi) {
                $d = $request->validate(['unit_id' => 'required|exists:unit,id', 'catatan' => 'nullable|string|max:2000']);
                $this->alur->tugaskan($pl, $aspirasi, (int) $d['unit_id'], $d['catatan'] ?? null);

                return 'Aspirasi ditugaskan ke unit '.$aspirasi->unit->nama.'.';
            })(),
            'tugaskan-ulang' => (function () use ($request, $pl, $aspirasi) {
                $d = $request->validate(['unit_id' => 'required|exists:unit,id', 'catatan' => 'required|string|max:2000'], [], ['catatan' => 'arahan']);
                $this->alur->tugaskanUlang($pl, $aspirasi, (int) $d['unit_id'], $d['catatan']);

                return 'Ditugaskan ulang dengan tenggat baru.';
            })(),
            'setujui' => (function () use ($teks, $pl, $aspirasi) {
                $this->alur->setujui($pl, $aspirasi, $teks('catatan', 'catatan keputusan', false));

                return 'Disetujui. Unit melanjutkan proses.';
            })(),
            'mulai' => (function () use ($pl, $aspirasi) {
                $this->alur->mulai($pl, $aspirasi);

                return 'Status menjadi Diproses.';
            })(),
            'progres' => (function () use ($teks, $pl, $aspirasi) {
                $this->alur->progres($pl, $aspirasi, $teks('progres', 'progres'));

                return 'Progres dicatat.';
            })(),
            'ajukan-keputusan' => (function () use ($teks, $pl, $aspirasi) {
                $this->alur->ajukanKeputusan($pl, $aspirasi, $teks('permintaan', 'keputusan yang dibutuhkan'));

                return 'Diajukan ke pimpinan.';
            })(),
            'selesaikan' => (function () use ($request, $pl, $aspirasi) {
                $d = $request->validate(['tanggapan' => 'required|string|max:2000', 'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:'.config('aspirasi.maks_ukuran_kb')],
                    [], ['tanggapan' => 'tanggapan penyelesaian', 'bukti' => 'bukti penyelesaian']);
                $this->alur->selesaikan($pl, $aspirasi, $d['tanggapan'], $request->file('bukti'));

                return 'Aspirasi selesai. Penyampai menerima notifikasi.';
            })(),
            default => abort(404),
        };

        return AksesAspirasi::bolehLihat($u, $this->peran(), $aspirasi->fresh())
            ? redirect()->route('aspirasi.show', $aspirasi)->with('ok', $pesan)
            : redirect()->route('beranda')->with('ok', $pesan);
    }

    /* ---------- berkas (disk privat, akses sesuai hak baca tiket) ---------- */

    public function lampiran(Lampiran $lampiran)
    {
        abort_unless(AksesAspirasi::bolehLihat($this->saya(), $this->peran(), $lampiran->aspirasi), 403);

        return Storage::disk('local')->response($lampiran->path, $lampiran->nama_berkas);
    }

    public function bukti(TindakLanjut $tindakLanjut)
    {
        abort_unless($tindakLanjut->bukti && AksesAspirasi::bolehLihat($this->saya(), $this->peran(), $tindakLanjut->aspirasi), 403);

        return Storage::disk('local')->response($tindakLanjut->bukti, $tindakLanjut->bukti_nama);
    }
}
