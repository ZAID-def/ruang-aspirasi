@extends('layouts.polos')
@section('judul', 'Persetujuan pemrosesan data')
@section('isi')
<div class="main main-narrow" style="padding-top:6vh">
  <form method="post" action="{{ route('persetujuan') }}" class="card">@csrf
    <h1>Persetujuan pemrosesan data</h1>
    <p>Halo, {{ auth()->user()->nama }}. Sebelum memakai Ruang Aspirasi, mohon baca cara sistem memproses data Anda sesuai Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi.</p>
    <ul>
      <li>Data yang diproses: nomor induk, nama, email, kelompok (guru/pegawai), unit kerja, dan isi aspirasi yang Anda kirim.</li>
      <li>Tujuannya hanya untuk pengelolaan dan evaluasi layanan serta fasilitas internal sekolah.</li>
      <li>Bila memilih mode anonim, identitas Anda disimpan terpisah dari isi aspirasi dan tidak ditampilkan kepada peran mana pun.</li>
      <li>Akses data dibatasi menurut peran. Setiap perubahan status dan setiap akses ke identitas penyampai dicatat dalam jejak audit.</li>
      <li>Dilarang mengirim konten bermuatan fitnah atau data pribadi pihak lain yang tidak relevan.</li>
    </ul>
    <label class="switch" for="cs"><input type="checkbox" id="cs" name="setuju" value="1"><span><b>Saya telah membaca dan menyetujui pemrosesan data di atas.</b><span class="hint">Persetujuan dicatat beserta waktunya.</span></span></label>
    @error('setuju')<div class="note bad" role="alert">{{ $message }}</div>@enderror
    <div class="row-btns"><button class="btn pri">Setuju dan lanjutkan</button></div>
  </form>
  <form method="post" action="{{ route('keluar') }}" style="margin-top:10px">@csrf<button class="btn">Batal dan keluar</button></form>
</div>
@endsection
