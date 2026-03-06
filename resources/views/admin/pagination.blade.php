@if ($paginator->hasPages())
<nav class="pagination-nav" aria-label="Pagination">
    <ul class="pagination-list">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <li class="page-item disabled">
                <span class="page-link">← আগের</span>
            </li>
        @else
            <li class="page-item">
                <a class="page-link" href="{{ $paginator->previousPageUrl() }}">← আগের</a>
            </li>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <li class="page-item disabled"><span class="page-link">{{ $element }}</span></li>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                    @else
                        <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <li class="page-item">
                <a class="page-link" href="{{ $paginator->nextPageUrl() }}">পরের →</a>
            </li>
        @else
            <li class="page-item disabled">
                <span class="page-link">পরের →</span>
            </li>
        @endif
    </ul>
</nav>

<style>
.pagination-nav { margin-top: 24px; display: flex; justify-content: center; }
.pagination-list { display: flex; gap: 6px; list-style: none; padding: 0; margin: 0; align-items: center; flex-wrap: wrap; }
.page-item .page-link,
.page-item span.page-link {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 36px; height: 36px; padding: 0 10px;
    border-radius: 8px;
    background: var(--surface2);
    border: 1px solid var(--border);
    color: var(--muted);
    text-decoration: none;
    font-family: 'Hind Siliguri', sans-serif;
    font-size: 13px;
    font-weight: 500;
    transition: all .2s;
    white-space: nowrap;
}
.page-item:not(.disabled):not(.active) .page-link:hover {
    background: var(--surface3);
    color: var(--text);
    border-color: var(--accent);
}
.page-item.active .page-link {
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    color: #fff;
    border-color: transparent;
}
.page-item.disabled .page-link { opacity: .35; cursor: not-allowed; }
</style>
@endif
