@extends('layouts.app')
@section('judul', 'Ajukan aspirasi')
@php
  $dataSub = $kategori->flatMap(fn ($k) => $k->subkategori->map(function ($s) use ($k, $sla) {
      $g = $s->urgensiAwal();
      $hint = $s->keselamatan ? "Subkategori keselamatan: urgensi otomatis Tinggi, verifikasi {$sla['Tinggi']->labelVerifikasi()}, penyelesaian {$sla['Tinggi']->labelPenyelesaian()}."
          : ($s->sensitif ? 'Subkategori sensitif: hanya Pimpinan yang dapat membaca dan menindaklanjuti.'
          : "Diteruskan ke unit {$s->unitDefault->nama} · urgensi awal {$g} · target selesai {$sla[$g]->labelPenyelesaian()}.");
      return ['id' => $s->id, 'kode' => $s->kode, 'nama' => $s->nama, 'kategori' => $k->kode, 'hint' => $hint];
  }))->values();
  $oldSub = old('subkategori_id');
  $oldKat = $oldSub ? optional($kategori->first(fn ($k) => $k->subkategori->contains('id', (int) $oldSub)))->kode : '';
@endphp
@section('isi')
<div class="form-col">
  <h1>Ajukan aspirasi</h1>
  <p class="hint">Untuk layanan dan fasilitas sekolah di luar kegiatan belajar mengajar. Kolom bertanda * wajib diisi.</p>
  <script type="application/json" id="data-sub">@json($dataSub)</script>
  <form id="fa" method="post" action="{{ route('aspirasi.store') }}" enctype="multipart/form-data" class="card" novalidate>@csrf
    <input type="hidden" name="durasi" id="a-durasi">
    <label class="fld" for="a-kat"><span>Kategori *</span>
      <select id="a-kat" autocomplete="off"><option value="">Pilih kategori</option>@foreach($kategori as $k)<option value="{{ $k->kode }}" @selected($oldKat === $k->kode)>{{ $k->kode }} · {{ $k->nama }}</option>@endforeach</select></label>
    <label class="fld" for="a-sub"><span>Subkategori *</span>
      <select id="a-sub" name="subkategori_id" data-old="{{ $oldSub }}" required disabled><option value="">Pilih kategori dahulu</option></select>
      <small id="a-subhint"></small>@error('subkategori_id')<span class="err">{{ $message }}</span>@enderror</label>
    <label class="fld" for="a-judul"><span>Judul singkat *</span><input id="a-judul" name="judul" maxlength="100" value="{{ old('judul') }}" placeholder="Contoh: Proyektor ruang 105 buram" required>@error('judul')<span class="err">{{ $message }}</span>@enderror</label>
    <label class="fld" for="a-desk"><span>Deskripsi *</span><textarea id="a-desk" name="deskripsi" rows="4" placeholder="Jelaskan apa yang terjadi, sejak kapan, dan dampaknya." required>{{ old('deskripsi') }}</textarea><small>Minimal 20 karakter.</small>@error('deskripsi')<span class="err">{{ $message }}</span>@enderror</label>
    @include('partials.lokasi', ['id' => 'a-lok'])
    <label class="fld" for="a-file"><span>Lampiran (opsional)</span><input id="a-file" name="lampiran[]" type="file" accept="image/jpeg,image/png,application/pdf" multiple>
      <small>Maksimal 3 berkas JPG, PNG, atau PDF, masing-masing 5 MB. Metadata lokasi (EXIF) pada foto dihapus saat diunggah.</small><ul class="files" id="a-files"></ul>
      @error('lampiran')<span class="err">{{ $message }}</span>@enderror @error('lampiran.*')<span class="err">{{ $message }}</span>@enderror</label>
    <label class="switch" for="a-anon"><input type="checkbox" id="a-anon" name="anonim" value="1" @checked(old('anonim'))><span><b>Kirim dengan mode anonim</b><span class="hint">Anda tetap masuk dengan akun terverifikasi, tetapi identitas disimpan terpisah dan tidak tampil bagi pengelola, unit penanggung jawab, maupun pimpinan. Status tetap bisa dipantau di halaman Aspirasi Saya.</span></span></label>
    <button class="btn pri wide" type="submit">Kirim aspirasi</button>
  </form>
</div>
@endsection
