@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Halaman">
        @if ($paginator->onFirstPage())
            <span class="disabled">&laquo; Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}">&laquo; Sebelumnya</a>
        @endif

        @foreach (range(1, $paginator->lastPage()) as $page)
            @if ($page == $paginator->currentPage())
                <span class="current">{{ $page }}</span>
            @else
                <a href="{{ $paginator->url($page) }}">{{ $page }}</a>
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}">Berikutnya &raquo;</a>
        @else
            <span class="disabled">Berikutnya &raquo;</span>
        @endif
    </nav>
@endif
