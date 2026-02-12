@if ($paginator->hasPages())
    <div class="pagination-container" role="navigation" aria-label="التصفح">
        <ul class="pagination">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="disabled" aria-disabled="true" aria-label="الصفحة السابقة">
                    <span aria-hidden="true"><i class="fas fa-chevron-right"></i></span>
                </li>
            @else
                <li>
                    <a href="javascript:void(0)" wire:click="previousPage" aria-label="الصفحة السابقة">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="disabled" aria-disabled="true"><span>{{ $element }}</span></li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="active" aria-current="page"><span>{{ $page }}</span></li>
                        @else
                            <li>
                                <a href="javascript:void(0)" wire:click="gotoPage({{ $page }})">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="javascript:void(0)" wire:click="nextPage" aria-label="الصفحة التالية">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
            @else
                <li class="disabled" aria-disabled="true" aria-label="الصفحة التالية">
                    <span aria-hidden="true"><i class="fas fa-chevron-left"></i></span>
                </li>
            @endif
        </ul>
    </div>

    {{-- Results Info --}}
    <div class="pagination-info">
        <span class="text-muted">
            عرض
            <strong>{{ $paginator->firstItem() }}</strong>
            -
            <strong>{{ $paginator->lastItem() }}</strong>
            من أصل
            <strong>{{ $paginator->total() }}</strong>
            نتيجة
        </span>
    </div>
@endif
