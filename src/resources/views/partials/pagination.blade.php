{{-- Paginação da loja. O Laravel manda $paginator e $elements --}}
@if ($paginator->hasPages())
    <nav class="paginacao" aria-label="Páginas">
        {{-- Anterior --}}
        @if ($paginator->onFirstPage())
            <span class="desativado">‹ Anterior</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">‹ Anterior</a>
        @endif

        {{-- Números das páginas --}}
        @foreach ($elements as $element)
            {{-- Os três pontinhos, quando há páginas demais --}}
            @if (is_string($element))
                <span class="desativado">{{ $element }}</span>
            @endif

            {{-- Um grupo de números, cada um com o seu endereço --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="atual" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Próxima --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">Próxima ›</a>
        @else
            <span class="desativado">Próxima ›</span>
        @endif
    </nav>
@endif
