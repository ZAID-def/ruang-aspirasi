@if($p->hasPages())
<nav class="pager" aria-label="Halaman">
  @if($p->onFirstPage())<span>&laquo; Sebelumnya</span>@else<a href="{{ $p->previousPageUrl() }}">&laquo; Sebelumnya</a>@endif
  <span class="on">Halaman {{ $p->currentPage() }} dari {{ $p->lastPage() }}</span>
  @if($p->hasMorePages())<a href="{{ $p->nextPageUrl() }}">Berikutnya &raquo;</a>@else<span>Berikutnya &raquo;</span>@endif
</nav>
@endif
