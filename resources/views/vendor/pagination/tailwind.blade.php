@if ($paginator->hasPages())
    <nav class="flex items-center justify-between gap-4" aria-label="Halaman">
        <p class="text-muted-foreground">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }}</p>
        <div class="flex gap-2">
            <a @class(['btn-outline', 'pointer-events-none opacity-50' => $paginator->onFirstPage()]) @if (! $paginator->onFirstPage()) href="{{ $paginator->previousPageUrl() }}" @endif rel="prev"><x-ikon nama="chevron-left" /> Sebelumnya</a>
            <a @class(['btn-outline', 'pointer-events-none opacity-50' => ! $paginator->hasMorePages()]) @if ($paginator->hasMorePages()) href="{{ $paginator->nextPageUrl() }}" @endif rel="next">Berikutnya <x-ikon nama="chevron-right" /></a>
        </div>
    </nav>
@endif
