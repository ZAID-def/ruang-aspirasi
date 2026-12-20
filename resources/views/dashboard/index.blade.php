@extends('layouts.app')
@section('judul', 'Dashboard')
@php
  use App\Support\Tampil;
  $bars = function ($rows, $hot = null) {
      $m = max(1, collect($rows)->max(fn ($r) => $r[1]));
      $h = '<div class="bars">';
      foreach ($rows as $r) {
          $h .= '<div class="bar"><span>'.e($r[0]).'</span><span class="bt"><i class="'.($hot && $r[0] === $hot ? 'hot' : '').'" style="width:'.round($r[1] / $m * 100, 1).'%"></i></span><span class="bn">'.$r[1].'</span></div>';
      }
      return new \Illuminate\Support\HtmlString($h.'</div>');
  };
  $labelPeriode = ['30' => '30 hari terakhir', '90' => '90 hari terakhir', '365' => '12 bulan terakhir', 'semua' => 'seluruh periode'][$periode];
@endphp
@section('isi')
<div class="head">
  <div>
    <p class="hint" style="margin:0 0 4px">{{ $peran === 'UN' ? 'Dashboard unit '.$saya->unit?->nama : 'Dashboard evaluasi layanan' }} · {{ $labelPeriode }}</p>
    <h1>{{ $r['capaian'] === null ? 'Belum ada aspirasi yang selesai pada periode ini' : $r['capaian'].'% aspirasi selesai sesuai tenggat SLA' }}</h1>
  </div>
  <form method="get" class="row-btns no-print" style="margin:0">
    <select name="periode" aria-label="Periode" style="width:auto" onchange="this.form.submit()">
      @foreach(['30' => '30 hari terakhir', '90' => '90 hari terakhir', '365' => '12 bulan terakhir', 'semua' => 'Seluruh periode'] as $k => $l)<option value="{{ $k }}" @selected($periode === $k)>{{ $l }}</option>@endforeach
    </select>
    <a class="btn" href="{{ route('dashboard.csv', ['periode' => $periode]) }}">Unduh CSV</a>
    <a class="btn" href="{{ route('laporan.cetak', ['periode' => $periode]) }}" target="_blank" rel="noopener">Cetak / PDF</a>
  </form>
</div>
<div class="kpis">
  <div class="kpi"><span>Aspirasi masuk</span><b>{{ $r['masuk'] }}</b><small>{{ $r['berjalan'] }} masih berjalan</small></div>
  <div class="kpi"><span>Selesai</span><b>{{ $r['selesai'] }}</b><small>{{ $r['tepat'] }} tepat waktu</small></div>
  <div class="kpi {{ $r['eskalasi'] ? 'hot' : '' }}"><span>Dieskalasi saat ini</span><b>{{ $r['eskalasi'] }}</b><small>Melewati tenggat SLA</small></div>
  <div class="kpi"><span>Rerata kepuasan</span><b>{{ $r['kepuasan'] === null ? '—' : number_format($r['kepuasan'], 1, ',', '.') }}<small style="font-size:16px"> / 5</small></b><small>{{ $r['jumlahSurvei'] }} survei</small></div>
  <div class="kpi"><span>Rerata waktu selesai</span><b style="font-size:clamp(20px,2.4vw,26px)">{{ $r['rerataMenit'] === null ? '—' : Tampil::durasi($r['rerataMenit']) }}</b><small>Sejak diajukan</small></div>
</div>
<div class="grid2">
  <div class="card penuh"><h2>Per kategori</h2>{{ $bars($perKategori) }}</div>
  <div class="card penuh"><h2>Per status</h2>@if($perStatus->isEmpty())<p class="hint">Belum ada data.</p>@else{{ $bars($perStatus, 'Dieskalasi') }}@endif</div>
  <div class="card penuh"><h2>Subkategori paling sering muncul</h2>@if($teratas->isEmpty())<p class="hint">Belum ada data.</p>@else{{ $bars($teratas->map(fn ($n, $k) => [$k, $n])->values()) }}@endif</div>
  @if($peran !== 'UN')
  @php $maksUnit = max(1, $perUnit->max('jumlah')); @endphp
  <div class="card unit-card"><h2>Per unit penanggung jawab</h2>
    <div class="scroll"><table class="tabel-unit">
      <thead><tr><th>Unit</th><th>Aspirasi</th><th class="kanan">Capaian SLA</th><th class="kanan">Kepuasan</th></tr></thead>
      <tbody>
      @foreach($perUnit as $u)
        <tr>
          <td class="nama">{{ $u['nama'] }}</td>
          <td><div class="isi-bar"><span class="bt"><i style="width:{{ round($u['jumlah'] / $maksUnit * 100, 1) }}%"></i></span><b class="num">{{ $u['jumlah'] }}</b></div></td>
          <td class="kanan num">{{ $u['capaian'] === null ? '—' : $u['capaian'].'%' }}</td>
          <td class="kanan num">{{ $u['kepuasan'] === null ? '—' : number_format($u['kepuasan'], 1, ',', '.') }}<small class="hint"> / 5</small></td>
        </tr>
      @endforeach
      </tbody>
    </table></div>
  </div>
  @endif
</div>
<p class="sim">Angka dihitung langsung dari basis data pada periode terpilih. Capaian SLA = aspirasi selesai yang tidak pernah dieskalasi dibagi seluruh aspirasi selesai. Identitas penyampai tidak ikut dalam rekap maupun ekspor.</p>
@endsection
