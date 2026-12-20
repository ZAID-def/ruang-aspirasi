@extends('layouts.app')
@php
  use App\Models\Peran;
  use App\Support\Tampil;
  $s = $a->subkategori;
  $aksi = fn ($n) => route('aspirasi.aksi', [$a, $n]);
  $adaAksi = collect(['ubah','kirim-klarifikasi','konfirmasi','verifikasi','tugaskan','mulai','progres','tugaskan-ulang','setujui'])->contains(fn ($x) => $boleh($x));
  $opsiSub = function ($pilih) use ($kategori) {
      $h = '';
      foreach ($kategori as $k) {
          $h .= '<optgroup label="'.e($k->kode.' · '.$k->nama).'">';
          foreach ($k->subkategori as $x) {
              $h .= '<option value="'.$x->id.'"'.($x->id === $pilih ? ' selected' : '').'>'.e($x->kode.' · '.$x->nama).($x->sensitif ? ' (sensitif)' : '').($x->keselamatan ? ' (keselamatan)' : '').'</option>';
          }
          $h .= '</optgroup>';
      }
      return new \Illuminate\Support\HtmlString($h);
  };
@endphp
@section('judul', $a->kode_tiket)
@section('isi')
<p style="margin:0 0 10px"><a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('beranda') }}">← Kembali</a></p>
<div class="detail-grid">
<div>
  <div class="card">
    <div class="sh-head"><div><span class="kode" style="font-size:18px">{{ $a->kode_tiket }}</span>{{ Tampil::status($a->status) }}{{ Tampil::urgensi($a->urgensi) }}@if($s->sensitif)<span class="tag">sensitif</span>@endif @if($s->keselamatan)<span class="tag">keselamatan</span>@endif</div></div>
    @if(session('baru'))<div class="note">Simpan kode tiket ini untuk memantau status. {{ $a->anonim ? 'Dikirim dengan mode anonim — identitas Anda tidak ditampilkan kepada pengelola, unit, maupun pimpinan.' : '' }}</div>@endif
    <h1 style="font-size:clamp(24px,2.6vw,32px)">{{ $a->judul }}</h1>
    <p class="desk">{{ $a->deskripsi }}</p>
    <dl class="meta">
      <div><dt>Subkategori</dt><dd>{{ $s->kode }} · {{ $s->nama }}<br><small class="hint">{{ $s->kategori->nama }}</small></dd></div>
      <div><dt>Lokasi</dt><dd>{{ $a->lokasi }}</dd></div>
      <div><dt>Penyampai</dt><dd>{{ $identitas['teks'] }}</dd></div>
      <div><dt>Unit penanggung jawab</dt><dd>{{ $a->unit?->nama ?? 'Belum ditugaskan' }}</dd></div>
      <div><dt>Diajukan</dt><dd class="num">{{ Tampil::waktu($a->created_at) }}</dd></div>
      <div><dt>Tenggat SLA</dt><dd style="{{ $a->terlambat() ? 'color:var(--acc);font-weight:600' : '' }}">@if(in_array($a->status, \App\Models\Aspirasi::AKTIF_SLA) && $a->tenggat){{ Tampil::waktu($a->tenggat) }} · @endif{{ Tampil::sla($a) }}</dd></div>
    </dl>
    @if($a->lampiran->count())
      <h3>Lampiran</h3>
      <ul class="files">@foreach($a->lampiran as $l)<li><a href="{{ route('berkas.lampiran', $l) }}" target="_blank" rel="noopener">{{ $l->nama_berkas }}</a> · {{ Tampil::ukuran($l->ukuran) }}</li>@endforeach</ul>
    @endif
    @if($a->tindakLanjut->count())
      <h3>Tindak lanjut</h3>
      @foreach($a->tindakLanjut as $t)
        <div class="tl"><b>{{ $t->jenis }} · {{ $t->unit?->nama }}</b>{{ $t->catatan }}
          @if($t->bukti)<br><small>Bukti: <a href="{{ route('berkas.bukti', $t) }}" target="_blank" rel="noopener">{{ $t->bukti_nama }}</a></small>@endif
          <br><small class="hint">{{ Tampil::waktu($t->waktu) }}</small></div>
      @endforeach
    @endif
    @if($a->survei)
      <h3>Survei kepuasan</h3>
      <div class="tl"><b>{{ $a->survei->skor }} / 5</b>{{ $a->survei->komentar ?: 'Tanpa komentar' }}</div>
    @endif
  </div>
</div>

<div>
  @if($adaAksi || $boleh('tolak') || $boleh('ajukan-keputusan'))
  <section class="acts" style="margin-top:0;background:var(--card);border:1px solid var(--line)">
    <h3>Tindakan sebagai {{ Peran::nama($peran) }}</h3>

    {{-- Penyampai --}}
    @if($boleh('ubah'))
      <p class="hint" style="margin-top:0">Anda masih dapat mengubah isi aspirasi sebelum diverifikasi.</p>
      <form method="post" action="{{ $aksi('ubah') }}">@csrf
        <label class="fld"><span>Judul</span><input name="judul" maxlength="100" value="{{ old('judul', $a->judul) }}"></label>
        <label class="fld"><span>Deskripsi</span><textarea name="deskripsi" rows="4">{{ old('deskripsi', $a->deskripsi) }}</textarea></label>
        @include('partials.lokasi', ['id' => 'e-lok', 'nilai' => $a->lokasi])
        <button class="btn pri">Simpan perubahan</button>
      </form>
    @endif
    @if($boleh('kirim-klarifikasi'))
      <div class="note warn"><b>Permintaan klarifikasi:</b> {{ $a->catatanTerakhir('Perlu Klarifikasi') }}</div>
      <form method="post" action="{{ $aksi('kirim-klarifikasi') }}">@csrf
        <label class="fld"><span>Perbarui deskripsi</span><textarea name="deskripsi" rows="5">{{ old('deskripsi', $a->deskripsi) }}</textarea></label>
        <button class="btn pri">Kirim klarifikasi</button>
      </form>
    @endif
    @if($boleh('konfirmasi'))
      @php $batas = $a->waktu_selesai?->copy()->addDays(config('aspirasi.hari_konfirmasi')); @endphp
      <p class="hint" style="margin-top:0">Unit sudah mencatat penyelesaian. Konfirmasi paling lambat {{ Tampil::waktu($batas) }}; setelah itu aspirasi ditutup otomatis.</p>
      <form method="post" action="{{ $aksi('konfirmasi') }}">@csrf
        <fieldset class="stars"><legend>Seberapa puas Anda dengan tindak lanjutnya? *</legend>
          @foreach([1,2,3,4,5] as $i)<label><input type="radio" name="skor" value="{{ $i }}" @checked(old('skor') == $i)><span>{{ $i }}</span></label>@endforeach
        </fieldset>
        <div class="scale"><span>1 sangat tidak puas</span><span>5 sangat puas</span></div>
        <label class="fld"><span>Komentar (opsional)</span><textarea name="komentar" rows="2">{{ old('komentar') }}</textarea></label>
        <button class="btn pri">Konfirmasi dan tutup</button>
      </form>
      <details class="reo"><summary>Tindak lanjut belum sesuai?</summary>
        <form method="post" action="{{ $aksi('buka-kembali') }}">@csrf
          <label class="fld"><span>Alasan pembukaan kembali *</span><textarea name="alasan" rows="2">{{ old('alasan') }}</textarea></label>
          <button class="btn">Ajukan pembukaan kembali</button>
        </form>
      </details>
    @endif

    {{-- Pengelola aspirasi / pimpinan: verifikasi --}}
    @if($boleh('verifikasi'))
      <form method="post" action="{{ $aksi('verifikasi') }}">@csrf
        <label class="fld"><span>Klasifikasi subkategori</span><select name="subkategori_id">{{ $opsiSub($a->subkategori_id) }}</select><small>Koreksi bila penyampai memilih subkategori yang kurang tepat. Subkategori keselamatan otomatis berurgensi Tinggi; subkategori sensitif diteruskan ke Pimpinan.</small></label>
        <label class="fld"><span>Urgensi</span><select name="urgensi" @disabled($s->keselamatan)>@foreach(['Tinggi','Sedang','Rendah'] as $g)<option @selected($g === ($s->keselamatan ? 'Tinggi' : $a->urgensi))>{{ $g }}</option>@endforeach</select></label>
        <button class="btn pri">Verifikasi aspirasi</button>
      </form>
      <hr style="border:0;border-top:1px solid var(--line);margin:18px 0">
      <form method="post" action="{{ $aksi('minta-klarifikasi') }}">@csrf
        <label class="fld"><span>Catatan klarifikasi atau alasan penolakan</span><textarea name="catatan" rows="2">{{ old('catatan') }}</textarea><small>Wajib diisi bila meminta klarifikasi atau menolak.</small></label>
        <div class="row-btns"><button class="btn">Minta klarifikasi</button><button class="btn danger" formaction="{{ $aksi('tolak') }}">Tolak</button></div>
      </form>
    @endif
    @if($boleh('tugaskan'))
      <form method="post" action="{{ $aksi('tugaskan') }}">@csrf
        <label class="fld"><span>Unit penanggung jawab</span><select name="unit_id">@foreach($unitList as $u)<option value="{{ $u->id }}" @selected($u->id === $s->unit_default_id)>{{ $u->nama }}</option>@endforeach</select></label>
        <label class="fld"><span>Catatan untuk unit (opsional)</span><textarea name="catatan" rows="2"></textarea></label>
        <button class="btn pri">Tugaskan</button>
      </form>
    @endif

    {{-- Unit penanggung jawab (atau pimpinan untuk unit Pimpinan) --}}
    @if($boleh('mulai'))
      <p class="hint" style="margin-top:0">Ubah status menjadi Diproses saat tindak lanjut dimulai.</p>
      <form method="post" action="{{ $aksi('mulai') }}">@csrf<button class="btn pri">Mulai proses</button></form>
    @endif
    @if($boleh('progres'))
      @if($a->status === 'Dieskalasi')<div class="note bad">Tenggat SLA terlampaui. Aspirasi ini sudah masuk daftar eskalasi pimpinan.</div>@endif
      <form method="post" action="{{ $aksi('progres') }}">@csrf
        <label class="fld"><span>Catat progres</span><textarea name="progres" rows="2" placeholder="Contoh: Barang sudah dipesan."></textarea></label>
        <button class="btn">Simpan progres</button>
      </form>
      <hr style="border:0;border-top:1px solid var(--line);margin:18px 0">
      <form method="post" action="{{ $aksi('selesaikan') }}" enctype="multipart/form-data">@csrf
        <label class="fld"><span>Tanggapan penyelesaian *</span><textarea name="tanggapan" rows="3" placeholder="Jelaskan tindakan yang sudah dilakukan."></textarea></label>
        <label class="fld"><span>Bukti penyelesaian</span><input type="file" name="bukti" accept="image/jpeg,image/png,application/pdf"><small>JPG, PNG, atau PDF, maksimal 5 MB.</small></label>
        <button class="btn pri">Tandai selesai</button>
      </form>
    @endif
    @if($boleh('ajukan-keputusan'))
      <hr style="border:0;border-top:1px solid var(--line);margin:18px 0">
      <form method="post" action="{{ $aksi('ajukan-keputusan') }}">@csrf
        <label class="fld"><span>Perlu keputusan kebijakan atau anggaran?</span><textarea name="permintaan" rows="2" placeholder="Jelaskan keputusan yang dibutuhkan."></textarea></label>
        <button class="btn">Ajukan ke pimpinan</button>
      </form>
    @endif

    {{-- Pimpinan --}}
    @if($boleh('tugaskan-ulang'))
      <div class="note bad">Melewati tenggat SLA{{ $a->status_sebelum_eskalasi ? ' saat berstatus '.$a->status_sebelum_eskalasi : '' }}. Berikan arahan dan tugaskan ulang, atau tolak bila tidak dapat ditindaklanjuti.</div>
      <form method="post" action="{{ $aksi('tugaskan-ulang') }}">@csrf
        <label class="fld"><span>Unit penanggung jawab</span><select name="unit_id">@foreach($unitList as $u)<option value="{{ $u->id }}" @selected($u->id === ($a->unit_id ?? $s->unit_default_id))>{{ $u->nama }}</option>@endforeach</select></label>
        <label class="fld"><span>Arahan atau alasan *</span><textarea name="catatan" rows="2"></textarea></label>
        <div class="row-btns"><button class="btn pri">Tugaskan ulang dengan tenggat baru</button><button class="btn danger" formaction="{{ $aksi('tolak-eskalasi') }}">Tolak aspirasi</button></div>
      </form>
    @endif
    @if($boleh('setujui'))
      <div class="note warn"><b>Permintaan unit:</b> {{ $a->catatanTerakhir('Menunggu Keputusan') }}</div>
      <form method="post" action="{{ $aksi('setujui') }}">@csrf
        <label class="fld"><span>Catatan keputusan</span><textarea name="catatan" rows="2"></textarea><small>Wajib diisi bila menolak.</small></label>
        <div class="row-btns"><button class="btn pri">Setujui dan lanjutkan proses</button><button class="btn danger" formaction="{{ $aksi('tolak-keputusan') }}">Tolak</button></div>
      </form>
    @endif
  </section>
  @elseif($peran === 'PG' && $s->sensitif)
    <div class="note">Subkategori sensitif. Sesuai matriks hak akses, hanya Pimpinan yang dapat menindaklanjuti, dan identitas penyampai tidak ditampilkan kepada Pengelola.</div>
  @endif

  <div class="card" style="margin-top:14px">
    <h3 style="margin-top:0">Riwayat status</h3>
    <ol class="tline">
      @foreach($a->riwayat as $r)
        <li><b>{{ $r->status_baru }}</b> · {{ Peran::nama($r->pelaku_peran) }}@if($r->pelaku && $peran !== 'P' && $r->pelaku_peran !== 'P') ({{ $r->pelaku->nama }})@endif
          <time>{{ Tampil::waktu($r->waktu, true) }}</time>@if($r->catatan)<span class="hint">{{ $r->catatan }}</span>@endif</li>
      @endforeach
    </ol>
  </div>
</div>
</div>
@endsection
