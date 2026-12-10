@if($paginator->hasPages())
    <ul class="pagination">
        @if(!$paginator->onFirstPage())
            <li><a href="{{ $paginator->url(1) }}">First</a></li>
            <li><a href="{{ $paginator->previousPageUrl() }}">Prev</a></li>
        @endif

        @for($page = 1; $page <= $paginator->lastPage(); $page++)
            @if($page === $paginator->currentPage())
                <li><a class="current">{{ $page }}</a></li>
            @else
                <li><a href="{{ $paginator->url($page) }}">{{ $page }}</a></li>
            @endif
        @endfor

        @if($paginator->hasMorePages())
            <li><a href="{{ $paginator->nextPageUrl() }}">Next</a></li>
            <li><a href="{{ $paginator->url($paginator->lastPage()) }}">Last</a></li>
        @endif
    </ul>
@endif
