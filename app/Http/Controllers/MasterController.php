<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\AturanSla;
use App\Models\IdentitasPenyampai;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Pengguna;
use App\Models\Peran;
use App\Models\Subkategori;
use App\Models\Unit;
use App\Services\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** Data master: pengguna, unit, kategori, subkategori, aturan SLA (KF-13). */
class MasterController extends Controller
{
    public function index()
    {
        return view('master.index', [
            'sla' => AturanSla::orderByRaw("FIELD(urgensi,'Tinggi','Sedang','Rendah')")->get(),
            'pengguna' => Pengguna::with(['peran', 'unit'])->orderBy('nama')->get(),
            'unit' => Unit::with('koordinator')->orderBy('id')->get(),
            'kategori' => Kategori::with('subkategori.unitDefault')->orderBy('kode')->get(),
            'semuaPeran' => Peran::orderBy('id')->get(),
            'lokasi' => Lokasi::orderBy('urutan')->orderBy('nama')->get(),
            'kelola' => $this->peran() === 'PG',
        ]);
    }

    private function hanyaPengelola(): void
    {
        abort_unless($this->peran() === 'PG', 403, 'Hanya Pengelola Aspirasi yang dapat mengubah data master ini.');
    }

    public function simpanSla(Request $request)
    {
        $aturan = [];
        foreach (['Tinggi', 'Sedang', 'Rendah'] as $g) {
            $aturan[$g] = $request->validate([
                "sla.$g.batas_verifikasi" => 'required|integer|min:1|max:999',
                "sla.$g.satuan_verifikasi" => 'required|in:jam,hari',
                "sla.$g.batas_penyelesaian" => 'required|integer|min:1|max:999',
                "sla.$g.satuan_penyelesaian" => 'required|in:jam,hari',
            ])['sla'][$g];
        }
        DB::transaction(function () use ($aturan) {
            foreach ($aturan as $g => $d) {
                AturanSla::where('urgensi', $g)->update($d + ['diubah_oleh' => $this->saya()->id, 'updated_at' => now()]);
            }
            Audit::catat($this->pelaku(), 'Ubah aturan SLA', collect($aturan)->map(fn ($d, $g) => "$g {$d['batas_verifikasi']} {$d['satuan_verifikasi']}/{$d['batas_penyelesaian']} {$d['satuan_penyelesaian']}")->join('; '));
        });

        return back()->with('ok', 'Aturan SLA disimpan. Berlaku untuk tenggat yang ditetapkan setelah ini.');
    }

    public function simpanPengguna(Request $request, ?Pengguna $pengguna = null)
    {
        $this->hanyaPengelola();
        $baru = ! $pengguna?->exists;
        $d = $request->validate([
            'nomor_induk' => ['required', 'string', 'max:30', Rule::unique('pengguna')->ignore($pengguna?->id)],
            'nama' => 'required|string|max:120',
            'email' => ['nullable', 'email', 'max:150', Rule::unique('pengguna')->ignore($pengguna?->id)],
            'kelompok' => 'required|in:guru,pegawai',
            'jabatan' => 'nullable|string|max:150',
            'unit_id' => 'nullable|exists:unit,id',
            'peran' => 'array',
            'peran.*' => 'in:PG,UN,PM',
            'password' => ($baru ? 'required' : 'nullable').'|string|min:8',
        ], [], ['nomor_induk' => 'nomor induk', 'password' => 'kata sandi']);
        $kode = array_values(array_unique(array_merge(['P'], $d['peran'] ?? [])));
        if (in_array('UN', $kode, true) && empty($d['unit_id'])) {
            return back()->withErrors(['unit_id' => 'Unit wajib dipilih untuk peran Unit Penanggung Jawab.'])->withInput();
        }
        if (in_array('PM', $kode, true) && $d['kelompok'] !== 'guru') {
            return back()->withErrors(['peran' => 'Peran Pimpinan hanya untuk guru dengan tugas tambahan.'])->withInput();
        }
        DB::transaction(function () use ($d, $kode, $pengguna, $baru) {
            $data = collect($d)->only(['nama', 'email', 'kelompok', 'jabatan', 'unit_id'])->all() + ['nomor_induk' => strtoupper($d['nomor_induk'])];
            if (! empty($d['password'])) {
                $data['password'] = $d['password'];
            }
            $p = $pengguna ?? new Pengguna(['aktif' => true]);
            $p->fill($data)->save();
            $p->peran()->sync(Peran::whereIn('kode', $kode)->pluck('id'));
            Audit::catat($this->pelaku(), ($baru ? 'Tambah' : 'Ubah').' pengguna ('.implode(', ', array_map([Peran::class, 'nama'], $kode)).')', $p->nomor_induk);
        });

        return redirect(route('master').'#pengguna')->with('ok', $baru ? 'Pengguna ditambahkan.' : 'Data pengguna diperbarui.');
    }

    public function togglePengguna(Pengguna $pengguna)
    {
        $this->hanyaPengelola();
        abort_if($pengguna->id === $this->saya()->id, 422, 'Tidak dapat menonaktifkan akun sendiri.');
        $pengguna->forceFill(['aktif' => ! $pengguna->aktif])->save();
        Audit::catat($this->pelaku(), ($pengguna->aktif ? 'Aktifkan' : 'Nonaktifkan').' akun pengguna', $pengguna->nomor_induk);

        return back()->with('ok', "Akun {$pengguna->nama} ".($pengguna->aktif ? 'diaktifkan.' : 'dinonaktifkan.'));
    }

    public function simpanUnit(Request $request, Unit $unit)
    {
        $this->hanyaPengelola();
        $d = $request->validate(['nama' => 'required|string|max:100', 'koordinator_id' => 'nullable|exists:pengguna,id']);
        $unit->update($d);
        Audit::catat($this->pelaku(), 'Ubah unit', $unit->kode);

        return back()->with('ok', 'Unit diperbarui.');
    }

    public function simpanKategori(Request $request)
    {
        $this->hanyaPengelola();
        $d = $request->validate(['kode' => 'required|alpha|size:3|unique:kategori,kode', 'nama' => 'required|string|max:100']);
        $k = Kategori::create(['kode' => strtoupper($d['kode']), 'nama' => $d['nama']]);
        Audit::catat($this->pelaku(), 'Tambah kategori', $k->kode);

        return back()->with('ok', 'Kategori ditambahkan.');
    }

    public function simpanSubkategori(Request $request, ?Subkategori $subkategori = null)
    {
        $this->hanyaPengelola();
        $baru = ! $subkategori?->exists;
        $d = $request->validate([
            'kategori_id' => ($baru ? 'required' : 'nullable').'|exists:kategori,id',
            'nama' => 'required|string|max:120',
            'unit_default_id' => 'required|exists:unit,id',
            'urgensi_default' => 'required|in:Tinggi,Sedang,Rendah',
            'sensitif' => 'nullable|boolean', 'keselamatan' => 'nullable|boolean', 'aktif' => 'nullable|boolean',
        ]);
        $d['sensitif'] = (bool) ($d['sensitif'] ?? false);
        $d['keselamatan'] = (bool) ($d['keselamatan'] ?? false);
        if ($d['sensitif']) {
            $d['unit_default_id'] = Unit::pimpinan()->id;
        }
        if ($baru) {
            $k = Kategori::findOrFail($d['kategori_id']);
            $n = Subkategori::where('kategori_id', $k->id)->count() + 1;
            do {
                $kode = $k->kode.'-'.str_pad((string) $n++, 2, '0', STR_PAD_LEFT);
            } while (Subkategori::where('kode', $kode)->exists());
            $subkategori = Subkategori::create($d + ['kode' => $kode, 'aktif' => true]);
        } else {
            $d['aktif'] = (bool) ($d['aktif'] ?? false);
            unset($d['kategori_id']);
            $subkategori->update($d);
        }
        Audit::catat($this->pelaku(), ($baru ? 'Tambah' : 'Ubah').' subkategori', $subkategori->kode);

        return back()->with('ok', 'Subkategori '.$subkategori->kode.' disimpan.');
    }

    public function simpanLokasi(Request $request, ?Lokasi $lokasi = null)
    {
        $this->hanyaPengelola();
        $baru = ! $lokasi?->exists;
        $d = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('lokasi', 'nama')->ignore($lokasi?->id), 'not_in:'.Lokasi::LAINNYA],
            'urutan' => 'nullable|integer|min:0|max:9999',
            'aktif' => 'nullable|boolean',
        ], [], ['nama' => 'nama lokasi']);
        $d['urutan'] ??= $baru ? ((int) Lokasi::max('urutan') + 10) : $lokasi->urutan;
        $d['aktif'] = $baru ? true : (bool) ($d['aktif'] ?? false);
        $lokasi = $baru ? Lokasi::create($d) : tap($lokasi)->update($d);
        Audit::catat($this->pelaku(), ($baru ? 'Tambah' : 'Ubah').' lokasi', $lokasi->nama);

        return redirect(route('master').'#lokasi')->with('ok', 'Lokasi "'.$lokasi->nama.'" disimpan.');
    }

    /* ---------- hapus (dengan pengaman integritas data) ---------- */

    private function gagalHapus(string $jangkar, string $pesan)
    {
        return redirect(route('master').'#'.$jangkar)->withErrors(['hapus' => $pesan])->with('gagal_di', $jangkar);
    }

    public function hapusPengguna(Pengguna $pengguna)
    {
        $this->hanyaPengelola();
        if ($pengguna->id === $this->saya()->id) {
            return $this->gagalHapus('pengguna', 'Tidak dapat menghapus akun sendiri.');
        }
        if (IdentitasPenyampai::where('pengguna_id', $pengguna->id)->exists()) {
            return $this->gagalHapus('pengguna', "{$pengguna->nama} sudah pernah mengajukan aspirasi, jadi akunnya tidak dapat dihapus agar riwayat aspirasi tetap utuh. Nonaktifkan akunnya saja.");
        }
        DB::transaction(function () use ($pengguna) {
            Unit::where('koordinator_id', $pengguna->id)->update(['koordinator_id' => null]);
            Audit::catat($this->pelaku(), 'Hapus pengguna '.$pengguna->nama, $pengguna->nomor_induk);
            $pengguna->delete();
        });

        return redirect(route('master').'#pengguna')->with('ok', "Pengguna {$pengguna->nama} dihapus.");
    }

    public function hapusUnit(Unit $unit)
    {
        $this->hanyaPengelola();
        if ($unit->kode === 'PIM') {
            return $this->gagalHapus('unit', 'Unit Pimpinan dipakai sistem untuk aspirasi sensitif dan eskalasi, jadi tidak dapat dihapus.');
        }
        $pakai = array_filter([
            Aspirasi::where('unit_id', $unit->id)->count() ? Aspirasi::where('unit_id', $unit->id)->count().' aspirasi' : null,
            Subkategori::where('unit_default_id', $unit->id)->count() ? Subkategori::where('unit_default_id', $unit->id)->count().' subkategori' : null,
            Pengguna::where('unit_id', $unit->id)->count() ? Pengguna::where('unit_id', $unit->id)->count().' pengguna' : null,
        ]);
        if ($pakai) {
            return $this->gagalHapus('unit', "Unit {$unit->nama} masih dipakai oleh ".implode(', ', $pakai).'. Pindahkan dulu ke unit lain sebelum menghapus.');
        }
        Audit::catat($this->pelaku(), 'Hapus unit '.$unit->nama, $unit->kode);
        $unit->delete();

        return redirect(route('master').'#unit')->with('ok', "Unit {$unit->nama} dihapus.");
    }

    public function simpanUnitBaru(Request $request)
    {
        $this->hanyaPengelola();
        $d = $request->validate(['kode' => 'required|alpha|max:10|unique:unit,kode', 'nama' => 'required|string|max:100',
            'koordinator_id' => 'nullable|exists:pengguna,id'], [], ['kode' => 'kode unit', 'nama' => 'nama unit']);
        $d['kode'] = strtoupper($d['kode']);
        $u = Unit::create($d);
        Audit::catat($this->pelaku(), 'Tambah unit '.$u->nama, $u->kode);

        return redirect(route('master').'#unit')->with('ok', "Unit {$u->nama} ditambahkan.");
    }

    public function hapusLokasi(Lokasi $lokasi)
    {
        $this->hanyaPengelola();
        Audit::catat($this->pelaku(), 'Hapus lokasi', $lokasi->nama);
        $lokasi->delete();

        return redirect(route('master').'#lokasi')->with('ok', "Lokasi \"{$lokasi->nama}\" dihapus. Aspirasi lama tetap menyimpan teks lokasinya.");
    }

    public function hapusKategori(Kategori $kategori)
    {
        $this->hanyaPengelola();
        $n = Subkategori::where('kategori_id', $kategori->id)->count();
        if ($n) {
            return $this->gagalHapus('kategori', "Kategori {$kategori->kode} masih punya {$n} subkategori. Hapus atau pindahkan subkategorinya dulu.");
        }
        Audit::catat($this->pelaku(), 'Hapus kategori '.$kategori->nama, $kategori->kode);
        $kategori->delete();

        return redirect(route('master').'#kategori')->with('ok', "Kategori {$kategori->nama} dihapus.");
    }

    public function hapusSubkategori(Subkategori $subkategori)
    {
        $this->hanyaPengelola();
        $n = Aspirasi::where('subkategori_id', $subkategori->id)->count();
        if ($n) {
            return $this->gagalHapus('kategori', "Subkategori {$subkategori->kode} sudah dipakai {$n} aspirasi, jadi tidak dapat dihapus. Nonaktifkan saja agar tidak muncul di formulir.");
        }
        Audit::catat($this->pelaku(), 'Hapus subkategori '.$subkategori->nama, $subkategori->kode);
        $subkategori->delete();

        return redirect(route('master').'#kategori')->with('ok', "Subkategori {$subkategori->kode} dihapus.");
    }
}
