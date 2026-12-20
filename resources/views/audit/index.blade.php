@extends('layouts.app')
@section('judul', 'Jejak audit')
@php use App\Support\Tampil; use App\Models\Peran; @endphp
@section('isi')
<div class="head"><div><h1>Jejak audit</h1><p class="hint">Setiap perubahan status, akses ke identitas penyampai, dan perubahan data master. Catatan tidak dapat diubah atau dihapus melalui antarmuka.</p></div></div>
<form method="get" class="filters" style="grid-template-columns:minmax(0,1fr) auto"><input name="q" value="{{ $q }}" placeholder="Cari pelaku, aksi, atau kode tiket" aria-label="Cari"><button class="btn">Cari</button></form>
@if($log->isEmpty())<div class="empty">Tidak ada catatan.</div>@else
<div class="card flush"><table class="stack">
  <thead><tr><th>Waktu</th><th>Pelaku</th><th>Peran</th><th>Aksi</th><th>Objek</th></tr></thead>
  <tbody>@foreach($log as $x)<tr><td class="num" data-l="Waktu">{{ Tampil::waktu($x->waktu) }}</td><td data-l="Pelaku">{{ $x->namaPelaku() }}</td><td data-l="Peran">{{ Peran::nama($x->peran) }}</td><td data-l="Aksi">{{ $x->aksi }}</td><td class="kode" data-l="Objek">{{ $x->objek }}</td></tr>@endforeach</tbody>
</table></div>
@include('partials.pager', ['p' => $log])
@endif
@endsection
