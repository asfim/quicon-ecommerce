{{--
    Storefront pagination (the default paginator views are Bootstrap, which the storefront does not load).

    @param \Illuminate\Contracts\Pagination\LengthAwarePaginator $paginator
--}}
@if($paginator->hasPages())
    <nav class="qbj-pager" aria-label="Pages">
        @if(! $paginator->onFirstPage())
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">&larr; Newer</a>
        @endif
        <span>Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
        @if($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">Older &rarr;</a>
        @endif
    </nav>
@endif
