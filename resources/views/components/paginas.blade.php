@props(['lista'])

@if ($lista->hasPages())
    <nav class="paginas" aria-label="Páginas">
        @unless ($lista->onFirstPage())
            <a class="suelto" href="{{ $lista->previousPageUrl() }}">Más nuevos</a>
        @endunless
        @if ($lista->hasMorePages())
            <a class="suelto" href="{{ $lista->nextPageUrl() }}">Más antiguos</a>
        @endif
    </nav>
@endif
