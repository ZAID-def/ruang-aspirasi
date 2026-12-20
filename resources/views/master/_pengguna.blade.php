@php $kode = $p ? $p->kodePeran() : (array) old('peran', []); @endphp
<div class="grid-form">
  <label class="fld"><span>Nomor induk</span><input name="nomor_induk" value="{{ $p->nomor_induk ?? old('nomor_induk') }}" required></label>
  <label class="fld"><span>Nama lengkap</span><input name="nama" value="{{ $p->nama ?? old('nama') }}" required></label>
  <label class="fld"><span>Email</span><input type="email" name="email" value="{{ $p->email ?? old('email') }}"></label>
  <label class="fld"><span>Kelompok</span><select name="kelompok">@foreach(['guru' => 'Guru', 'pegawai' => 'Pegawai'] as $k => $l)<option value="{{ $k }}" @selected(($p->kelompok ?? old('kelompok')) === $k)>{{ $l }}</option>@endforeach</select></label>
  <label class="fld"><span>Jabatan</span><input name="jabatan" value="{{ $p->jabatan ?? old('jabatan') }}"></label>
  <label class="fld"><span>Unit</span><select name="unit_id"><option value="">—</option>@foreach(\App\Models\Unit::orderBy('id')->get() as $u)<option value="{{ $u->id }}" @selected(($p->unit_id ?? old('unit_id')) == $u->id)>{{ $u->nama }}</option>@endforeach</select></label>
  <label class="fld"><span>{{ $p ? 'Kata sandi baru (kosongkan bila tetap)' : 'Kata sandi awal' }}</span><input type="password" name="password" minlength="8" autocomplete="new-password" {{ $p ? '' : 'required' }}></label>
</div>
<fieldset style="border:0;padding:0;margin:0 0 12px"><legend class="hint">Peran tambahan (Penyampai otomatis)</legend>
  @foreach(['PG' => 'Pengelola Aspirasi', 'UN' => 'Unit Penanggung Jawab', 'PM' => 'Pimpinan (khusus guru dengan tugas tambahan)'] as $k => $l)
    <label class="chk"><input type="checkbox" name="peran[]" value="{{ $k }}" @checked(in_array($k, $kode, true))> {{ $l }}</label>
  @endforeach
</fieldset>
