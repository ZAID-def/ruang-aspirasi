@extends('layouts.polos')
@section('judul', 'Sesi berakhir')
@section('isi')
<div class="main main-narrow" style="padding-top:10vh"><div class="card">
  <p class="hint" style="margin:0">Kode 419</p><h1>Sesi berakhir</h1>
  <p>Halaman terlalu lama terbuka. Muat ulang lalu coba lagi.</p>
  <div class="row-btns"><a class="btn pri" href="{{ url('/') }}">Kembali ke beranda</a></div>
</div></div>
@endsection
