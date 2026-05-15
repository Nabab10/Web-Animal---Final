@if ($paginator->hasPages())
<ul class="pagination">


    @if ($paginator->onFirstPage())
        <li class="page-item previous disabled">
            <a href="#" class="page-link">‹</a>
        </li>
    @else
        <li class="page-item previous">
            <a href="#" class="page-link"
               data-page="{{ $paginator->currentPage() - 1 }}">‹</a>
        </li>
    @endif

    {{-- Pages --}}
    @foreach ($paginator->links()->elements as $element)
        @if (is_array($element))
            @foreach ($element as $page => $url)
                <li class="page-item {{ $page == $paginator->currentPage() ? 'active' : '' }}">
                    <a href="#"
                       class="page-link"
                       data-page="{{ $page }}">
                        {{ $page }}
                    </a>
                </li>
            @endforeach
        @endif
    @endforeach

    {{-- Next --}}
    @if ($paginator->hasMorePages())
        <li class="page-item next">
            <a href="#" class="page-link"
               data-page="{{ $paginator->currentPage() + 1 }}">›</a>
        </li>
    @else
        <li class="page-item next disabled">
            <a href="#" class="page-link">›</a>
        </li>
    @endif

</ul>
@endif