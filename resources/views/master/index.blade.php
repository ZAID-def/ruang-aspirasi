@extends('layouts.app')
@section('judul', 'Data master')
@php use App\Support\Tampil; $units = $unit; @endphp
@section('isi')
<div class="head"><div><h1>Data master</h1><p class="hint">{{ $kelola ? 'Kelola aturan SLA, pengguna, unit, dan taksonomi kategori.' : 'Pimpinan dapat membaca data master dan mengubah aturan SLA.' }}</p></div></div>
<div class="tabs" style="margin-bottom:18px">
  @foreach(['sla' => 'Aturan SLA', 'pengguna' => 'Pengguna', 'unit' => 'Unit', 'lokasi' => 'Lokasi', 'kategori' => 'Kategori'] as $k => $l)
    <a href="#{{ $k }}" style="flex:none;min-height:40px;display:inline-flex;align-items:center;padding:0 14px;border-radius:20px;border:1px solid var(--line);text-decoration:none;font-weight:600;font-size:14px;background:var(--card);color:inherit">{{ $l }}</a>
  @endforeach
</div>

<section id="sla" class="card" style="margin-bottom:16px">
  <h2>Aturan SLA per urgensi</h2>
  <p class="hint">Dihitung dalam jam dan hari kerja sekolah ({{ implode(', ', array_map(fn ($d) => ['','Sen','Sel','Rab','Kam','Jum','Sab','Min'][$d], config('aspirasi.hari_kerja'))) }}, {{ config('aspirasi.jam_mulai') }}–{{ config('aspirasi.jam_selesai') }}). Perubahan berlaku untuk tenggat yang ditetapkan setelahnya.</p>
  <form method="post" action="{{ route('master.sla') }}">@csrf
    <div class="scroll"><table>
      <thead><tr><th>Urgensi</th><th>Batas verifikasi</th><th>Batas penyelesaian</th><th>Terakhir diubah</th></tr></thead>
      <tbody>@foreach($sla as $s)<tr>
        <td>{{ Tampil::urgensi($s->urgensi) }}</td>
        <td><div style="display:flex;gap:6px"><input type="number" min="1" name="sla[{{ $s->urgensi }}][batas_verifikasi]" value="{{ $s->batas_verifikasi }}" style="max-width:90px" aria-label="Batas verifikasi {{ $s->urgensi }}"><select name="sla[{{ $s->urgensi }}][satuan_verifikasi]" style="max-width:110px">@foreach(['jam','hari'] as $x)<option @selected($s->satuan_verifikasi === $x)>{{ $x }}</option>@endforeach</select></div></td>
        <td><div style="display:flex;gap:6px"><input type="number" min="1" name="sla[{{ $s->urgensi }}][batas_penyelesaian]" value="{{ $s->batas_penyelesaian }}" style="max-width:90px" aria-label="Batas penyelesaian {{ $s->urgensi }}"><select name="sla[{{ $s->urgensi }}][satuan_penyelesaian]" style="max-width:110px">@foreach(['jam','hari'] as $x)<option @selected($s->satuan_penyelesaian === $x)>{{ $x }}</option>@endforeach</select></div></td>
        <td class="hint">{{ Tampil::waktu($s->updated_at) }}</td>
      </tr>@endforeach</tbody>
    </table></div>
    <div class="row-btns"><button class="btn pri">Simpan aturan SLA</button></div>
  </form>
</section>

<section id="pengguna" class="card flush" style="margin-bottom:16px">
  <div style="padding:18px 20px 0"><h2>Pengguna</h2><p class="hint">Hanya guru dan pegawai SMK IT Baitul Aziz Majalaya. Setiap akun otomatis berperan sebagai Penyampai. Akun yang sudah pernah mengajukan aspirasi tidak dapat dihapus, hanya dinonaktifkan.</p></div>
  @if(session('gagal_di') === 'pengguna')<div class="note bad" role="alert" style="margin:12px 20px 0">{{ $errors->first('hapus') }}</div>@endif
  <table class="stack">
    <thead><tr><th>Nomor induk</th><th>Nama</th><th>Kelompok dan jabatan</th><th>Peran dan unit</th><th>Status</th></tr></thead>
    <tbody>
    @foreach($pengguna as $p)
      <tr>
        <td class="num" data-l="Nomor induk">{{ $p->nomor_induk }}</td>
        <td data-l="Nama"><b>{{ $p->nama }}</b><br><small class="hint">{{ $p->email }}</small></td>
        <td data-l="Kelompok">{{ $p->kelompok_label }} · {{ $p->jabatan }}</td>
        <td data-l="Peran">{{ $p->peran->sortBy('id')->pluck('nama_peran')->join(', ') }}{{ $p->unit ? ' · '.$p->unit->nama : '' }}
          @if($kelola)
          <details class="edit"><summary>Ubah</summary>
            <form method="post" action="{{ route('master.pengguna.ubah', $p) }}">@csrf
              @include('master._pengguna', ['p' => $p])
              <button class="btn pri">Simpan</button>
            </form>
          </details>
          @endif
        </td>
        <td data-l="Status">@if($kelola && $p->id !== $saya->id)
          <div class="aksi-baris"><form method="post" action="{{ route('master.pengguna.status', $p) }}">@csrf<button class="btn kecil {{ $p->aktif ? 'st-aktif' : 'st-nonaktif' }}" title="{{ $p->aktif ? 'Klik untuk menonaktifkan' : 'Klik untuk mengaktifkan' }}">{{ $p->aktif ? 'Aktif · nonaktifkan' : 'Nonaktif · aktifkan' }}</button></form>
          <form method="post" action="{{ route('master.pengguna.hapus', $p) }}" data-konfirmasi="Hapus akun {{ $p->nama }}? Tindakan ini tidak dapat dibatalkan.">@csrf<button class="btn danger kecil">Hapus</button></form></div>
          @else <span class="lbl-status {{ $p->aktif ? 'st-aktif' : 'st-nonaktif' }}">{{ $p->aktif ? 'Aktif' : 'Nonaktif' }}</span> @endif</td>
      </tr>
    @endforeach
    </tbody>
  </table>
  @if($kelola)
  <div style="padding:16px 20px 20px">
    <details class="edit" @if($errors->any() && old('_form') === 'pengguna-baru') open @endif><summary>+ Tambah pengguna</summary>
      <form method="post" action="{{ route('master.pengguna') }}">@csrf<input type="hidden" name="_form" value="pengguna-baru">
        @include('master._pengguna', ['p' => null])
        <button class="btn pri">Tambah pengguna</button>
      </form>
    </details>
  </div>
  @endif
</section>

<section id="unit" class="card flush" style="margin-bottom:16px">
  <div style="padding:18px 20px 0"><h2>Unit penanggung jawab</h2><p class="hint">Unit yang masih dipakai aspirasi, subkategori, atau pengguna tidak dapat dihapus. Unit Pimpinan dipakai sistem dan selalu ada.</p></div>
  @if(session('gagal_di') === 'unit')<div class="note bad" role="alert" style="margin:12px 20px 0">{{ $errors->first('hapus') }}</div>@endif
  <table class="stack"><thead><tr><th>Kode</th><th>Nama</th><th>Koordinator</th>@if($kelola)<th></th>@endif</tr></thead><tbody>
    @foreach($units as $u)<tr><td class="kode" data-l="Kode">{{ $u->kode }}</td>
      <td data-l="Nama">{{ $u->nama }}</td>
      <td data-l="Koordinator">{{ $u->koordinator?->nama ?? '—' }}
        @if($kelola)<details class="edit"><summary>Ubah</summary><form method="post" action="{{ route('master.unit', $u) }}">@csrf
          <label class="fld"><span>Nama unit</span><input name="nama" value="{{ $u->nama }}"></label>
          <label class="fld"><span>Koordinator</span><select name="koordinator_id"><option value="">—</option>@foreach($pengguna as $p)<option value="{{ $p->id }}" @selected($p->id === $u->koordinator_id)>{{ $p->nama }}</option>@endforeach</select></label>
          <button class="btn pri">Simpan</button></form></details>@endif
      </td>@if($kelola)<td data-l="Aksi" class="kanan-aksi">@if($u->kode !== 'PIM')<form method="post" action="{{ route('master.unit.hapus', $u) }}" data-konfirmasi="Hapus unit {{ $u->nama }}? Tindakan ini tidak dapat dibatalkan.">@csrf<button class="btn danger kecil">Hapus</button></form>@endif</td>@endif</tr>@endforeach
  </tbody></table>
  @if($kelola)
  <div style="padding:16px 20px 20px"><details class="edit"><summary>+ Tambah unit</summary><form method="post" action="{{ route('master.unit.baru') }}">@csrf
    <div class="grid-form"><label class="fld"><span>Kode (huruf, maks. 10)</span><input name="kode" maxlength="10" required style="text-transform:uppercase" placeholder="Contoh: PRP"></label>
    <label class="fld"><span>Nama unit</span><input name="nama" maxlength="100" required placeholder="Contoh: Perpustakaan"></label>
    <label class="fld"><span>Koordinator</span><select name="koordinator_id"><option value="">—</option>@foreach($pengguna as $p)<option value="{{ $p->id }}">{{ $p->nama }}</option>@endforeach</select></label></div>
    <button class="btn pri">Tambah unit</button></form></details></div>
  @endif
</section>

<section id="lokasi" class="card flush" style="margin-bottom:16px">
  <div style="padding:18px 20px 0"><h2>Lokasi</h2><p class="hint">Pilihan pada dropdown lokasi di formulir aspirasi, diurutkan menurut nomor urutan. Penyampai tetap bisa memilih "Lainnya" untuk menulis lokasi sendiri. Lokasi nonaktif atau dihapus tidak muncul di dropdown, tetapi aspirasi lama tetap menyimpan teks lokasinya.</p></div>
  @if(session('gagal_di') === 'lokasi')<div class="note bad" role="alert" style="margin:12px 20px 0">{{ $errors->first('hapus') }}</div>@endif
  <table class="stack"><thead><tr><th>Urutan</th><th>Nama lokasi</th><th>Status</th></tr></thead><tbody>
    @foreach($lokasi as $l)<tr style="{{ $l->aktif ? '' : 'opacity:.55' }}"><td class="num" data-l="Urutan">{{ $l->urutan }}</td>
      <td data-l="Nama">{{ $l->nama }}
        @if($kelola)<details class="edit"><summary>Ubah</summary><form method="post" action="{{ route('master.lokasi.ubah', $l) }}">@csrf
          <div class="grid-form"><label class="fld"><span>Nama lokasi</span><input name="nama" value="{{ $l->nama }}" maxlength="100" required></label>
          <label class="fld"><span>Urutan</span><input type="number" name="urutan" value="{{ $l->urutan }}" min="0"></label></div>
          <label class="chk"><input type="checkbox" name="aktif" value="1" @checked($l->aktif)> Aktif (tampil di dropdown)</label>
          <button class="btn pri">Simpan</button></form></details>@endif</td>
      <td data-l="Status"><div class="aksi-baris"><span class="lbl-status {{ $l->aktif ? 'st-aktif' : 'st-nonaktif' }}">{{ $l->aktif ? 'Aktif' : 'Nonaktif' }}</span>@if($kelola)<form method="post" action="{{ route('master.lokasi.hapus', $l) }}" data-konfirmasi="Hapus lokasi {{ $l->nama }}? Tindakan ini tidak dapat dibatalkan.">@csrf<button class="btn danger kecil">Hapus</button></form>@endif</div></td></tr>@endforeach
  </tbody></table>
  @if($kelola)
  <div style="padding:16px 20px 20px"><details class="edit"><summary>+ Tambah lokasi</summary><form method="post" action="{{ route('master.lokasi') }}">@csrf
    <div class="grid-form"><label class="fld"><span>Nama lokasi</span><input name="nama" maxlength="100" required placeholder="Contoh: Gedung C"></label>
    <label class="fld"><span>Urutan (opsional)</span><input type="number" name="urutan" min="0" placeholder="Otomatis di akhir"></label></div>
    <button class="btn pri">Tambah lokasi</button></form></details></div>
  @endif
</section>

<section id="kategori" class="card flush">
  <div style="padding:18px 20px 0"><h2>Taksonomi kategori aspirasi</h2><p class="hint">Subkategori keselamatan otomatis berurgensi Tinggi. Subkategori sensitif hanya dapat ditindaklanjuti Pimpinan. Subkategori yang sudah dipakai aspirasi tidak dapat dihapus, hanya dinonaktifkan; kategori bisa dihapus setelah semua subkategorinya kosong.</p></div>
  @if(session('gagal_di') === 'kategori')<div class="note bad" role="alert" style="margin:12px 20px 0">{{ $errors->first('hapus') }}</div>@endif
  <table class="stack"><thead><tr><th>Kode</th><th>Subkategori</th><th>Unit default</th><th>Urgensi default</th><th>Penanda</th></tr></thead><tbody>
  @foreach($kategori as $k)
    <tr><td colspan="5" style="background:var(--bg);font-weight:700"><div class="aksi-baris" style="justify-content:space-between"><span>{{ $k->kode }} · {{ $k->nama }}</span>@if($kelola && $k->subkategori->isEmpty())<form method="post" action="{{ route('master.kategori.hapus', $k) }}" data-konfirmasi="Hapus kategori {{ $k->nama }}? Tindakan ini tidak dapat dibatalkan.">@csrf<button class="btn danger kecil">Hapus</button></form>@endif</div></td></tr>
    @foreach($k->subkategori as $s)
      <tr style="{{ $s->aktif ? '' : 'opacity:.55' }}"><td class="kode" data-l="Kode">{{ $s->kode }}</td><td data-l="Subkategori">{{ $s->nama }}{{ $s->aktif ? '' : ' (nonaktif)' }}
        @if($kelola)<details class="edit"><summary>Ubah</summary><form method="post" action="{{ route('master.subkategori.ubah', $s) }}">@csrf
          @include('master._sub', ['s' => $s])<label class="chk"><input type="checkbox" name="aktif" value="1" @checked($s->aktif)> Aktif (dapat dipilih penyampai)</label>
          <button class="btn pri">Simpan</button></form></details>@endif</td>
        <td data-l="Unit default">{{ $s->unitDefault->nama }}</td><td data-l="Urgensi">{{ Tampil::urgensi($s->urgensiAwal()) }}</td>
        <td data-l="Penanda"><div class="aksi-baris">@if($s->sensitif)<span class="tag">sensitif</span>@endif @if($s->keselamatan)<span class="tag">keselamatan</span>@endif @if($kelola)<form method="post" action="{{ route('master.subkategori.hapus', $s) }}" data-konfirmasi="Hapus subkategori {{ $s->kode }}? Tindakan ini tidak dapat dibatalkan.">@csrf<button class="btn danger kecil">Hapus</button></form>@endif</div></td></tr>
    @endforeach
  @endforeach
  </tbody></table>
  @if($kelola)
  <div class="grid2" style="padding:16px 20px 20px">
    <details class="edit"><summary>+ Tambah subkategori</summary><form method="post" action="{{ route('master.subkategori') }}">@csrf
      <label class="fld"><span>Kategori</span><select name="kategori_id">@foreach($kategori as $k)<option value="{{ $k->id }}">{{ $k->kode }} · {{ $k->nama }}</option>@endforeach</select></label>
      @include('master._sub', ['s' => null])<button class="btn pri">Tambah subkategori</button></form></details>
    <details class="edit"><summary>+ Tambah kategori</summary><form method="post" action="{{ route('master.kategori') }}">@csrf
      <label class="fld"><span>Kode (3 huruf)</span><input name="kode" maxlength="3" style="text-transform:uppercase"></label>
      <label class="fld"><span>Nama kategori</span><input name="nama"></label><button class="btn pri">Tambah kategori</button></form></details>
  </div>
  @endif
</section>
@endsection
