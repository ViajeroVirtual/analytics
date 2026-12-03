@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Paginación" class="mt-12 flex items-center justify-center gap-2">
        @if ($paginator->onFirstPage())
            <span class="flex h-10 w-10 items-center justify-center rounded-sm border border-zinc-900 text-zinc-700"><i class="fa-solid fa-chevron-left text-xs"></i></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="flex h-10 w-10 items-center justify-center rounded-sm border border-zinc-800 text-zinc-400 hover:border-tactical-accent hover:text-white" aria-label="Anterior"><i class="fa-solid fa-chevron-left text-xs"></i></a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-2 text-zinc-600">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="flex h-10 min-w-10 items-center justify-center rounded-sm bg-tactical-accent px-3 font-mono text-sm font-bold text-white">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="flex h-10 min-w-10 items-center justify-center rounded-sm border border-zinc-800 px-3 font-mono text-sm text-zinc-400 hover:border-tactical-accent hover:text-white">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="flex h-10 w-10 items-center justify-center rounded-sm border border-zinc-800 text-zinc-400 hover:border-tactical-accent hover:text-white" aria-label="Siguiente"><i class="fa-solid fa-chevron-right text-xs"></i></a>
        @else
            <span class="flex h-10 w-10 items-center justify-center rounded-sm border border-zinc-900 text-zinc-700"><i class="fa-solid fa-chevron-right text-xs"></i></span>
        @endif
    </nav>
@endif
