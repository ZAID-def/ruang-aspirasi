@php
    use App\Models\Peran;
    $nav = [
        'P' => [['penyampai.beranda', 'Beranda'], ['aspirasi.create', 'Ajukan aspirasi'], ['aspirasi.saya', 'Aspirasi saya']],
        'PG' => [['antrean', 'Antrean verifikasi'], ['aspirasi.semua', 'Semua aspirasi'], ['dashboard', 'Dashboard'], ['master', 'Data master'], ['audit', 'Jejak audit']],
        'UN' => [['unit', 'Antrean unit'], ['dashboard', 'Dashboard unit']],
        'PM' => [['dashboard', 'Dashboard'], ['eskalasi', 'Eskalasi dan keputusan'], ['aspirasi.semua', 'Semua aspirasi'], ['master', 'Data master'], ['audit', 'Jejak audit']],
    ][$peran] ?? [];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('judul', 'Ruang Aspirasi') · Ruang Aspirasi</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v=7">
</head>
<body>
<header class="top">
  <a class="brand" href="{{ route('beranda') }}" style="color:#fff;text-decoration:none">
    <svg width="34" height="34" viewBox="0 0 34 34" aria-hidden="true"><path d="M4 9a3 3 0 0 1 3-3h20a3 3 0 0 1 3 3v4a4 4 0 0 0 0 8v4a3 3 0 0 1-3 3H7a3 3 0 0 1-3-3v-4a4 4 0 0 0 0-8z" fill="#fff"/><path d="M11 14h12M11 19h8" stroke="#0b5d5b" stroke-width="2.4" stroke-linecap="round"/></svg>
    <div><b>Ruang Aspirasi</b><span>SMK IT Baitul Aziz Majalaya</span></div>
  </a>
  <div class="who">
    <a class="bell" href="{{ route('notifikasi') }}" aria-label="Notifikasi, {{ $jumlahNotif }} belum dibaca">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
      @if($jumlahNotif)<i>{{ $jumlahNotif > 99 ? '99+' : $jumlahNotif }}</i>@endif
    </a>
    <div>
      <b>{{ $saya->nama }}</b>
      @if(count($saya->kodePeran()) > 1)
        <form method="post" action="{{ route('peran') }}" class="inline">@csrf
          <select id="rolesel" name="peran" aria-label="Peran aktif">
            @foreach($saya->kodePeran() as $k)<option value="{{ $k }}" @selected($k === $peran)>{{ Peran::nama($k) }}</option>@endforeach
          </select>
          <noscript><button class="lo">Ganti</button></noscript>
        </form>
      @else
        <span>{{ Peran::nama($peran) }} · {{ $saya->kelompok_label }}</span>
      @endif
    </div>
    <form method="post" action="{{ route('keluar') }}" class="inline">@csrf<button class="lo">Keluar</button></form>
  </div>
</header>
<div class="shell">
  <nav class="side" aria-label="Navigasi">
    @foreach($nav as [$r, $l])
      <a class="nv {{ request()->routeIs($r) ? 'on' : '' }}" href="{{ route($r) }}">{{ $l }}@if(!empty($hitung[$r]))<em>{{ $hitung[$r] }}</em>@endif</a>
    @endforeach
    <div class="side-foot"><span>Masuk sebagai {{ $saya->nomor_induk }}<br></span><a href="{{ route('akun.sandi') }}" style="font-size:13px;font-weight:600">Ganti kata sandi</a></div>
  </nav>
  <main class="main">
    @if(session('ok'))<div class="alert" role="status">{{ session('ok') }}</div>@endif
    @if(session('info'))<div class="alert info" role="status">{{ session('info') }}</div>@endif
    @if($errors->any())<div class="alert bad" role="alert">{{ $errors->has('hapus') ? 'Tidak dapat dihapus:' : 'Periksa kembali isian Anda:' }}<ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
    @yield('isi')
  </main>
</div>
<script src="{{ asset('js/app.js') }}?v=7"></script>
</body>
</html>
