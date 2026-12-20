@php use App\Support\Tampil; @endphp
@if($daftar->isEmpty())
  <div class="empty">{{ $kosong ?? 'Belum ada aspirasi di sini.' }}</div>
@else
<div class="card flush">
  <table class="stack">
    <thead><tr><th>Kode</th><th>Judul</th><th>Subkategori</th><th>Urgensi</th><th>Status</th><th>Tenggat SLA</th></tr></thead>
    <tbody>
    @foreach($daftar as $a)
      <tr class="row" data-href="{{ route('aspirasi.show', $a) }}" tabindex="0">
        <td class="kode" data-l="Kode"><a href="{{ route('aspirasi.show', $a) }}" style="color:inherit;text-decoration:none">{{ $a->kode_tiket }}</a></td>
        <td data-l="Judul"><b>{{ $a->judul }}</b> @if($a->sensitif())<span class="tag">sensitif</span>@endif<br><small class="hint">{{ Tampil::waktu($a->created_at) }}</small></td>
        <td data-l="Subkategori">{{ $a->subkategori->kode }} · {{ $a->subkategori->nama }}</td>
        <td data-l="Urgensi">{{ Tampil::urgensi($a->urgensi) }}</td>
        <td data-l="Status">{{ Tampil::status($a->status) }}</td>
        <td data-l="Tenggat SLA" class="num {{ $a->terlambat() ? 'late' : '' }}">{{ Tampil::sla($a) }}</td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>
@endif
