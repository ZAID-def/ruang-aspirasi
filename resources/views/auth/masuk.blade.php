@extends('layouts.polos')
@section('judul', 'Masuk')
@section('isi')
<div class="login">
  <section class="lg-art">
    <svg class="ticket" viewBox="0 0 400 230" aria-hidden="true"><defs><mask id="tm"><rect width="400" height="230" fill="#fff"/><circle cx="282" cy="0" r="15" fill="#000"/><circle cx="282" cy="230" r="15" fill="#000"/></mask></defs>
      <rect width="400" height="230" rx="18" fill="#fbfdfc" mask="url(#tm)"/><line x1="282" y1="24" x2="282" y2="206" stroke="#0b5d5b" stroke-width="2" stroke-dasharray="5 7"/>
      <text x="30" y="50" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="22" fill="#0b5d5b">ASP-2611-0017</text>
      <text x="30" y="74" font-family="Plus Jakarta Sans,sans-serif" font-size="12" fill="#566866">AMN-05 · Kerusakan struktur bangunan</text>
      <rect x="30" y="94" width="214" height="9" rx="4.5" fill="#dbe8e5"/><rect x="30" y="112" width="186" height="9" rx="4.5" fill="#dbe8e5"/><rect x="30" y="130" width="120" height="9" rx="4.5" fill="#dbe8e5"/>
      <rect x="30" y="160" width="74" height="26" rx="13" fill="#fde5de"/><text x="67" y="177" text-anchor="middle" font-family="Plus Jakarta Sans,sans-serif" font-weight="700" font-size="12" fill="#c8401f">Tinggi</text>
      <rect x="112" y="160" width="96" height="26" rx="13" fill="#e1efec"/><text x="160" y="177" text-anchor="middle" font-family="Plus Jakarta Sans,sans-serif" font-weight="700" font-size="12" fill="#0b5d5b">Diverifikasi</text>
      <g transform="rotate(-16 341 115)" fill="none" stroke="#c8401f"><circle cx="341" cy="115" r="42" stroke-width="3"/><circle cx="341" cy="115" r="34" stroke-width="1.5"/>
      <text x="341" y="111" text-anchor="middle" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="12" fill="#c8401f" stroke="none">DITINDAK</text><text x="341" y="127" text-anchor="middle" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="12" fill="#c8401f" stroke="none">LANJUTI</text></g></svg>
    <h1>Sampaikan aspirasi, pantau tindak lanjutnya.</h1>
    <p>Kanal resmi aspirasi dan umpan balik guru dan pegawai SMK IT Baitul Aziz Majalaya tentang layanan dan fasilitas sekolah di luar kegiatan belajar mengajar.</p>
  </section>
  <section class="lg-form">
    <form method="post" action="{{ url('/masuk') }}" class="card" novalidate>@csrf
      <h2>Masuk</h2>
      <p class="hint">Hanya untuk guru dan pegawai terdaftar.</p>
      <label class="fld" for="l-ni"><span>Nomor induk</span><input id="l-ni" name="nomor_induk" value="{{ old('nomor_induk') }}" autocomplete="username" placeholder="Contoh: BA-1021" required autofocus></label>
      <label class="fld" for="l-pw"><span>Kata sandi</span><input id="l-pw" name="password" type="password" autocomplete="current-password" required></label>
      <label class="chk"><input type="checkbox" name="ingat" value="1"> Ingat saya di perangkat ini</label>
      @if($errors->any())<div class="note bad" role="alert">{{ $errors->first() }}</div>@endif
      <button class="btn pri wide" type="submit">Masuk</button>
    </form>
    @if($demo->isNotEmpty())
    <div>
      <h3>Akun simulasi</h3>
      <p class="hint">Hanya tampil di luar mode produksi. Kata sandi semua akun: <b>aspirasi</b>.</p>
      <div class="demo-list">
        @foreach($demo as $d)
          <button type="button" class="demo-btn" onclick="document.getElementById('l-ni').value='{{ $d->nomor_induk }}';document.getElementById('l-pw').value='aspirasi';document.getElementById('l-pw').focus()">
            <b>{{ $d->nama }}</b><span>{{ $d->jabatan }}</span><em>{{ $d->peran->sortBy('id')->pluck('nama_peran')->join(' · ') }}{{ $d->aktif ? '' : ' · nonaktif' }}</em>
          </button>
        @endforeach
      </div>
    </div>
    @endif
  </section>
</div>
@endsection
