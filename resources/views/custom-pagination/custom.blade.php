@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navegación de páginas" class="flex flex-col items-center">
        {{-- Información de página actual --}}
        <div class="mb-4 text-sm text-gray-400">
            Página {{ $paginator->currentPage() }} de {{ $paginator->lastPage() }}
        </div>

        <ul class="pagination">
            {{-- Primera página --}}
            @if ($paginator->currentPage() > 3)
                <li>
                    <a href="{{ $paginator->url(1) }}">1</a>
                </li>
                @if ($paginator->currentPage() > 4)
                    <li class="disabled" aria-disabled="true">
                        <span>...</span>
                    </li>
                @endif
            @endif

            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="disabled" aria-disabled="true">
                    <span>&laquo;</span>
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev">&laquo;</a>
                </li>
            @endif

            {{-- Páginas cercanas --}}
            @for ($i = max(1, $paginator->currentPage() - 2); $i <= min($paginator->lastPage(), $paginator->currentPage() + 2); $i++)
                @if ($i == $paginator->currentPage())
                    <li class="active" aria-current="page">
                        <span>{{ $i }}</span>
                    </li>
                @else
                    <li>
                        <a href="{{ $paginator->url($i) }}">{{ $i }}</a>
                    </li>
                @endif
            @endfor

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next">&raquo;</a>
                </li>
            @else
                <li class="disabled" aria-disabled="true">
                    <span>&raquo;</span>
                </li>
            @endif

            {{-- Última página --}}
            @if ($paginator->currentPage() < $paginator->lastPage() - 2)
                @if ($paginator->currentPage() < $paginator->lastPage() - 3)
                    <li class="disabled" aria-disabled="true">
                        <span>...</span>
                    </li>
                @endif
                <li>
                    <a href="{{ $paginator->url($paginator->lastPage()) }}">{{ $paginator->lastPage() }}</a>
                </li>
            @endif
        </ul>
    </nav>
@endif
