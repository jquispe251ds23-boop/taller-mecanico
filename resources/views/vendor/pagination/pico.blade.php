@if ($paginator->hasPages())
    <nav class="paginacion" aria-label="Paginación">
        <div class="paginacion-info">
            <small>
                Mostrando <strong>{{ $paginator->firstItem() }}</strong> a <strong>{{ $paginator->lastItem() }}</strong>
                de <strong>{{ $paginator->total() }}</strong> resultados
            </small>
        </div>

        <ul class="paginacion-lista">
            {{-- Botón Anterior --}}
            @if ($paginator->onFirstPage())
                <li><span class="pag-item deshabilitado" aria-disabled="true">&lsaquo; Anterior</span></li>
            @else
                <li><a class="pag-item" href="{{ $paginator->previousPageUrl() }}" rel="prev">&lsaquo; Anterior</a></li>
            @endif

            {{-- Números de página --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="pag-item puntos" aria-disabled="true">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li><span class="pag-item activo" aria-current="page">{{ $page }}</span></li>
                        @else
                            <li><a class="pag-item" href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Botón Siguiente --}}
            @if ($paginator->hasMorePages())
                <li><a class="pag-item" href="{{ $paginator->nextPageUrl() }}" rel="next">Siguiente &rsaquo;</a></li>
            @else
                <li><span class="pag-item deshabilitado" aria-disabled="true">Siguiente &rsaquo;</span></li>
            @endif
        </ul>
    </nav>
@endif