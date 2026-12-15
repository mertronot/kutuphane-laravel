@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Sayfalama Gezintisi" class="custom-pagination">
        <div class="pagination-info">
            <span>
                Toplam <strong>{{ $paginator->total() }}</strong> kayıttan 
                <strong>{{ $paginator->firstItem() }}</strong> - <strong>{{ $paginator->lastItem() }}</strong> arası gösteriliyor
            </span>
        </div>

        <div class="pagination-buttons">
            {{-- Önceki Sayfa --}}
            @if ($paginator->onFirstPage())
                <span class="page-btn disabled" aria-disabled="true">
                    <span>&lsaquo; Önceki</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="page-btn">
                    <span>&lsaquo; Önceki</span>
                </a>
            @endif

            {{-- Sayfa Numaraları --}}
            @foreach ($elements as $element)
                {{-- Üç Nokta Ayracı --}}
                @if (is_string($element))
                    <span class="page-btn disabled" aria-disabled="true"><span>{{ $element }}</span></span>
                @endif

                {{-- Dizi Elemanları --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="page-btn active" aria-current="page"><span>{{ $page }}</span></span>
                        @else
                            <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Sonraki Sayfa --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="page-btn">
                    <span>Sonraki &rsaquo;</span>
                </a>
            @else
                <span class="page-btn disabled" aria-disabled="true">
                    <span>Sonraki &rsaquo;</span>
                </span>
            @endif
        </div>
    </nav>
@endif
