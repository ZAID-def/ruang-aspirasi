@extends('layouts.polos')
@section('judul', 'Terjadi kesalahan')
@section('isi')
<div class="main main-narrow" style="padding-top:10vh"><div class="card">
  <p class="hint" style="margin:0">Kode 500</p><h1>Terjadi kesalahan</h1>
  <p>Sistem mengalami kendala. Coba lagi beberapa saat lagi.</p>
  <div class="row-btns"><a class="btn pri" href="{{ url('/') }}">Kembali ke beranda</a></div>
</div></div>
@endsection
