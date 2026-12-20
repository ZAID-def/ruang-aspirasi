@extends('layouts.app')
@section('judul', 'Beranda')
@section('isi')
<div class="head">
  <div><h1>Selamat datang, {{ \Illuminate\Support\Str::before($saya->nama, ' ') }}</h1><p class="hint">{{ $saya->jabatan }}</p></div>
  <a class="btn pri" href="{{ route('aspirasi.create') }}">Ajukan aspirasi</a>
</div>
<div class="kpis">
  <div class="kpi"><span>Sedang berjalan</span><b>{{ $milik->whereIn('status', \App\Models\Aspirasi::TERBUKA)->count() }}</b></div>
  <div class="kpi {{ $perlu->count() ? 'hot' : '' }}"><span>Perlu tindakan Anda</span><b>{{ $perlu->count() }}</b><small>Klarifikasi atau konfirmasi</small></div>
  <div class="kpi"><span>Selesai dan ditutup</span><b>{{ $milik->whereIn('status', ['Selesai', 'Ditutup'])->count() }}</b></div>
</div>
@if($perlu->count())
  <h2>Perlu tindakan Anda</h2>
  @include('partials.tabel', ['daftar' => $perlu])
@endif
<h2 style="margin-top:22px">Aspirasi terbaru</h2>
@include('partials.tabel', ['daftar' => $milik->take(5), 'kosong' => 'Anda belum pernah mengajukan aspirasi.'])
@endsection
