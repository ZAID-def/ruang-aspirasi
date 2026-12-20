@extends('layouts.polos')
@section('judul', 'Laporan aspirasi')
@php use App\Support\Tampil; @endphp
@section('isi')
<div class="main" style="margin:auto">
  <div class="row-btns no-print" style="margin-bottom:16px"><button class="btn pri" onclick="window.print()">Cetak atau simpan sebagai PDF</button></div>
  <p class="hint" style="margin:0">SMK IT Baitul Aziz Majalaya · Laporan berkala Ruang Aspirasi</p>
  <h1>Rekap aspirasi guru dan pegawai</h1>
  <p>Periode: {{ ['30' => '30 hari terakhir', '90' => '90 hari terakhir', '365' => '12 bulan terakhir', 'semua' => 'seluruh periode'][$periode] }} · dicetak {{ Tampil::waktu(now(), true) }} oleh {{ auth()->user()->nama }}</p>
  <div class="kpis">
    <div class="kpi"><span>Aspirasi masuk</span><b>{{ $r['masuk'] }}</b></div>
    <div class="kpi"><span>Selesai</span><b>{{ $r['selesai'] }}</b></div>
    <div class="kpi"><span>Capaian SLA</span><b>{{ $r['capaian'] === null ? '—' : $r['capaian'].'%' }}</b></div>
    <div class="kpi"><span>Rerata kepuasan</span><b>{{ $r['kepuasan'] === null ? '—' : number_format($r['kepuasan'], 1, ',', '.') }}</b></div>
  </div>
  <h2>Per kategori</h2>
  <table><thead><tr><th>Kategori</th><th style="text-align:right">Jumlah</th></tr></thead><tbody>@foreach($perKategori as [$k, $n])<tr><td>{{ $k }}</td><td class="num" style="text-align:right">{{ $n }}</td></tr>@endforeach</tbody></table>
  <h2 style="margin-top:20px">Daftar aspirasi</h2>
  <table><thead><tr><th>Kode</th><th>Judul</th><th>Subkategori</th><th>Urgensi</th><th>Status</th><th>Unit</th><th>Kepuasan</th></tr></thead>
    <tbody>@foreach($a as $x)<tr><td class="kode">{{ $x->kode_tiket }}</td><td>{{ $x->judul }}</td><td>{{ $x->subkategori->kode }}</td><td>{{ $x->urgensi }}</td><td>{{ $x->status }}{{ $x->pernah_dieskalasi ? ' (pernah dieskalasi)' : '' }}</td><td>{{ $x->unit?->nama ?? '—' }}</td><td class="num">{{ $x->survei?->skor ?? '—' }}</td></tr>@endforeach</tbody></table>
  <p class="sim">Identitas penyampai tidak dicantumkan dalam laporan.</p>
</div>
@endsection
