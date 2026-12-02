@if ($paginator->hasPages())
    @php
        $windowSize = 4;
        $lastPage = $paginator->lastPage();
        $currentPage = $paginator->currentPage();
        $windowStart = max(1, min($currentPage - 1, $lastPage - $windowSize + 1));
        $windowEnd = min($lastPage, $windowStart + $windowSize - 1);
    @endphp
    <nav class="admin-pagination" aria-label="{{ __('table.pagination') }}">
        <ul class="pagination justify-content-center">
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link" aria-hidden="true">&laquo;&laquo;</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->url(1) }}" aria-label="{{ __('table.pagination_first') }}">&laquo;&laquo;</a>
                </li>
            @endif

            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link" aria-hidden="true">&laquo;</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('table.pagination_prev') }}">&laquo;</a>
                </li>
            @endif

            @for ($page = $windowStart; $page <= $windowEnd; $page++)
                @if ($page === $currentPage)
                    <li class="page-item active d-inline-flex d-md-none" aria-current="page">
                        <span class="page-link">{{ $page }}</span>
                    </li>
                @else
                    <li class="page-item d-inline-flex d-md-none">
                        <a class="page-link" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                    </li>
                @endif
            @endfor

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="page-item disabled d-none d-md-inline-flex">
                        <span class="page-link">{{ $element }}</span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active d-none d-md-inline-flex" aria-current="page">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item d-none d-md-inline-flex">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('table.pagination_next') }}">&raquo;</a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link" aria-hidden="true">&raquo;</span>
                </li>
            @endif

            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->url($lastPage) }}" aria-label="{{ __('table.pagination_last') }}">&raquo;&raquo;</a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link" aria-hidden="true">&raquo;&raquo;</span>
                </li>
            @endif
        </ul>
        <p class="pagination-status text-center small mt-2 mb-0">{{ __('table.pagination_status', ['current' => $currentPage, 'last' => $lastPage]) }}</p>
    </nav>
@endif
