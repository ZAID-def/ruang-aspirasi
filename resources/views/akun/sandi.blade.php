@extends('layouts.app')
@section('judul', 'Ganti kata sandi')
@section('isi')
<div class="form-col">
  <h1>Ganti kata sandi</h1>
  <form method="post" action="{{ route('akun.sandi') }}" class="card">@csrf
    <label class="fld"><span>Kata sandi lama</span><input type="password" name="sandi_lama" required autocomplete="current-password"></label>
    <label class="fld"><span>Kata sandi baru</span><input type="password" name="password" required minlength="8" autocomplete="new-password"><small>Minimal 8 karakter.</small></label>
    <label class="fld"><span>Ulangi kata sandi baru</span><input type="password" name="password_confirmation" required autocomplete="new-password"></label>
    <button class="btn pri">Simpan kata sandi</button>
  </form>
</div>
@endsection
