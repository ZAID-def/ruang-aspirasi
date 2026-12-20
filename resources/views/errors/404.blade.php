@extends('layouts.polos')
@section('judul', 'Tidak ditemukan')
@section('isi')
<div class="main main-narrow" style="padding-top:10vh"><div class="card">
  <p class="hint" style="margin:0">Kode 404</p><h1>Tidak ditemukan</h1>
  <p>Halaman atau tiket yang Anda cari tidak ada.</p>
  <div class="row-btns"><a class="btn pri" href="{{ url('/') }}">Kembali ke beranda</a></div>
</div></div>
@endsection
