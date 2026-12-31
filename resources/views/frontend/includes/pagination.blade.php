@if($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $start = max(2, $current - 1);
        $end = min($last - 1, $current + 1);

        if ($current <= 3) {
            $end = min($last - 1, 4);
        }
        if ($current >= $last - 2) {
            $start = max(2, $last - 3);
        }
    @endphp
    <ul class="pagination">
        @if(!$paginator->onFirstPage())
            <li><a href="{{ $paginator->url(1) }}">First</a></li>
            <li><a href="{{ $paginator->previousPageUrl() }}">Prev</a></li>
        @endif

        @if($current === 1)
            <li><a class="current">1</a></li>
        @else
            <li><a href="{{ $paginator->url(1) }}">1</a></li>
        @endif

        @if($start > 2)
            <li><span class="tt-page-ellipsis" style="padding: 6px 8px; color: #64748b; font-weight: 700;">&hellip;</span></li>
        @endif

        @for($page = $start; $page <= $end; $page++)
            @if($page === $current)
                <li><a class="current">{{ $page }}</a></li>
            @else
                <li><a href="{{ $paginator->url($page) }}">{{ $page }}</a></li>
            @endif
        @endfor

        @if($end < $last - 1)
            <li><span class="tt-page-ellipsis" style="padding: 6px 8px; color: #64748b; font-weight: 700;">&hellip;</span></li>
        @endif

        @if($last > 1)
            @if($current === $last)
                <li><a class="current">{{ $last }}</a></li>
            @else
                <li><a href="{{ $paginator->url($last) }}">{{ $last }}</a></li>
            @endif
        @endif

        @if($paginator->hasMorePages())
            <li><a href="{{ $paginator->nextPageUrl() }}">Next</a></li>
            <li><a href="{{ $paginator->url($last) }}">Last</a></li>
        @endif
    </ul>
@endif
