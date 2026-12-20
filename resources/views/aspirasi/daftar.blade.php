@extends('layouts.app')
@section('judul', $judul)
@section('isi')
<div class="head">
  <div><h1>{{ $judul }}</h1><p class="hint">{{ $sub }}</p></div>
  @if(isset($filter))<a class="btn" href="{{ route('dashboard.csv', ['periode' => 'semua']) }}">Unduh CSV</a>@endif
</div>
@if(!empty($cariKode))
  <form method="get" action="{{ route('aspirasi.cari') }}" class="filters" style="grid-template-columns:minmax(0,1fr) auto">
    <input name="kode" placeholder="Buka tiket dengan kode, mis. ASP-2611-0013" aria-label="Kode tiket" value="{{ request('kode') }}">
    <button class="btn">Buka tiket</button>
  </form>
@endif
@if(isset($filter))
  <form method="get" class="filters">
    <input name="q" value="{{ $filter['q'] ?? '' }}" placeholder="Cari kode, judul, atau lokasi" aria-label="Cari">
    <select name="status" aria-label="Status"><option value="">Semua status</option>@foreach(\App\Models\Aspirasi::STATUS as $s)<option @selected(($filter['status'] ?? '') === $s)>{{ $s }}</option>@endforeach</select>
    <select name="kategori" aria-label="Kategori"><option value="">Semua kategori</option>@foreach($kategori as $k)<option value="{{ $k->kode }}" @selected(($filter['kategori'] ?? '') === $k->kode)>{{ $k->nama }}</option>@endforeach</select>
    <div class="row-btns" style="margin:0"><button class="btn pri">Terapkan</button><a class="btn" href="{{ url()->current() }}">Atur ulang</a></div>
  </form>
@endif
@if(empty($tanpaTab))
  <div class="tabs" role="tablist">
    @foreach($tab as $k => [$label, $isi])
      <a role="tab" aria-selected="{{ $k === $aktif ? 'true' : 'false' }}" class="{{ $k === $aktif ? 'on' : '' }}" href="{{ request()->fullUrlWithQuery(['tab' => $k]) }}"
         style="flex:none;min-height:40px;display:inline-flex;align-items:center;padding:0 14px;border-radius:20px;border:1px solid var(--line);text-decoration:none;font-weight:600;font-size:14px;{{ $k === $aktif ? 'background:var(--ink);color:var(--bg);border-color:var(--ink)' : 'background:var(--card);color:inherit' }}">{{ $label }}<b style="margin-left:6px;opacity:.7">{{ $isi->count() }}</b></a>
    @endforeach
  </div>
@endif
@include('partials.tabel', ['daftar' => $tab[$aktif][1], 'kosong' => 'Tidak ada aspirasi pada bagian ini.'])
@endsection
