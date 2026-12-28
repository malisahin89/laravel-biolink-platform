@props(['paginator'])

@if ($paginator->hasPages())
    <nav aria-label="Sayfalar" class="flex items-center justify-between gap-3">
        @if ($paginator->previousPageUrl())
            <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-outline">Önceki</a>
        @else
            <span></span>
        @endif
        <p class="text-sm text-muted">{{ $paginator->currentPage() }}/{{ $paginator->lastPage() }}</p>
        @if ($paginator->nextPageUrl())
            <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-outline">Sonraki</a>
        @else
            <span></span>
        @endif
    </nav>
@endif
