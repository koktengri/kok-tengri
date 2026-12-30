@if ($paginator->hasPages())
<nav class="sayfala" aria-label="Sayfalama">
    @if ($paginator->onFirstPage())<span class="gri pasif">Önceki</span>@else<a class="gri" href="{{ $paginator->previousPageUrl() }}" rel="prev">Önceki</a>@endif
    <span class="no">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
    @if ($paginator->hasMorePages())<a class="gri" href="{{ $paginator->nextPageUrl() }}" rel="next">Sonraki</a>@else<span class="gri pasif">Sonraki</span>@endif
</nav>
@endif