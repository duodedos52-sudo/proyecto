@if ($paginator->hasPages())
    <nav class="flex gap" style="justify-content:center;">
        @if ($paginator->onFirstPage())
            <span class="btn btn-ghost" style="opacity:.4;cursor:default;padding:8px 11px;"><x-icono n="flecha-izq" /></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-ghost" style="padding:8px 11px;"><x-icono n="flecha-izq" /></a>
        @endif

        @php
            $inicio = max($paginator->currentPage() - 2, 1);
            $fin = min($inicio + 4, $paginator->lastPage());
        @endphp

        @if ($inicio > 1)
            <a href="{{ $paginator->url(1) }}" class="btn btn-ghost" style="padding:8px 13px;">1</a>
            @if ($inicio > 2)
                <span class="muted" style="align-self:center;">…</span>
            @endif
        @endif

        @for ($pagina = $inicio; $pagina <= $fin; $pagina++)
            @if ($pagina == $paginator->currentPage())
                <span class="btn btn-primary" style="cursor:default;padding:8px 13px;">{{ $pagina }}</span>
            @else
                <a href="{{ $paginator->url($pagina) }}" class="btn btn-ghost" style="padding:8px 13px;">{{ $pagina }}</a>
            @endif
        @endfor

        @if ($fin < $paginator->lastPage())
            @if ($fin < $paginator->lastPage() - 1)
                <span class="muted" style="align-self:center;">…</span>
            @endif
            <a href="{{ $paginator->url($paginator->lastPage()) }}" class="btn btn-ghost" style="padding:8px 13px;">{{ $paginator->lastPage() }}</a>
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-ghost" style="padding:8px 11px;"><x-icono n="punta" /></a>
        @else
            <span class="btn btn-ghost" style="opacity:.4;cursor:default;padding:8px 11px;"><x-icono n="punta" /></span>
        @endif
    </nav>
@endif
