@extends('layouts.polos')
@section('judul', 'Akses ditolak')
@section('isi')
<div class="main main-narrow" style="padding-top:10vh"><div class="card">
  <p class="hint" style="margin:0">Kode 403</p><h1>Akses ditolak</h1>
  <p>{{ $exception->getMessage() ?: 'Halaman atau data ini berada di luar hak akses peran Anda sesuai matriks hak akses.' }}</p>
  <div class="row-btns"><a class="btn pri" href="{{ url('/') }}">Kembali ke beranda</a></div>
</div></div>
@endsection
