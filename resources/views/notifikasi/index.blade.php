@extends('layouts.app')
@section('judul', 'Notifikasi')
@php use App\Support\Tampil; @endphp
@section('isi')
<div class="head"><div><h1>Notifikasi</h1></div>
  @if($jumlahNotif)<form method="post" action="{{ route('notifikasi.baca-semua') }}">@csrf<button class="btn">Tandai semua dibaca</button></form>@endif</div>
@if($daftar->isEmpty())<div class="empty">Belum ada notifikasi.</div>@else
<div class="card flush">@foreach($daftar as $n)
  <a class="nrow {{ $n->dibaca ? '' : 'new' }}" href="{{ route('notifikasi.buka', $n) }}"><b style="font-weight:{{ $n->dibaca ? 500 : 700 }}">{{ $n->pesan }}</b><br><small class="hint">{{ Tampil::waktu($n->created_at) }}</small></a>
@endforeach</div>
@include('partials.pager', ['p' => $daftar])
@endif
@endsection
