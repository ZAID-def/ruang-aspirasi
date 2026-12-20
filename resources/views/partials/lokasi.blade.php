{{-- Dropdown lokasi dengan opsi "Lainnya" untuk isian manual. $nilai = lokasi tersimpan (opsional). --}}
@php
  $daftar = \App\Models\Lokasi::pilihan();
  $nilai = $nilai ?? '';
  $pilih = old('lokasi_pilihan', $nilai === '' ? '' : ($daftar->contains($nilai) ? $nilai : \App\Models\Lokasi::LAINNYA));
  $manual = old('lokasi_lain', $pilih === \App\Models\Lokasi::LAINNYA ? $nilai : '');
  $id = $id ?? 'lok';
@endphp
<div class="fld lokasi-pilih" data-lainnya="{{ \App\Models\Lokasi::LAINNYA }}">
  <label for="{{ $id }}-pilih"><span>Lokasi *</span></label>
  <select id="{{ $id }}-pilih" name="lokasi_pilihan" required>
    <option value="">Pilih lokasi</option>
    @foreach($daftar as $l)<option value="{{ $l }}" @selected($pilih === $l)>{{ $l }}</option>@endforeach
    <option value="{{ \App\Models\Lokasi::LAINNYA }}" @selected($pilih === \App\Models\Lokasi::LAINNYA)>Lainnya (isi manual)</option>
  </select>
  <div class="lokasi-lain" @if($pilih !== \App\Models\Lokasi::LAINNYA) hidden @endif style="margin-top:8px">
    <label for="{{ $id }}-lain" class="hint" style="display:block;margin-bottom:4px">Tulis lokasinya</label>
    <input id="{{ $id }}-lain" name="lokasi_lain" maxlength="150" value="{{ $manual }}" placeholder="Contoh: Gedung B, ruang 105">
  </div>
  <small>Pilih yang paling dekat. Tambahkan detail ruangan di deskripsi bila perlu, atau pilih Lainnya.</small>
  @error('lokasi_pilihan')<span class="err">{{ $message }}</span>@enderror
  @error('lokasi_lain')<span class="err">{{ $message }}</span>@enderror
</div>
