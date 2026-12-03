<article class="group corner-frame relative flex h-full flex-col overflow-hidden rounded-sm border border-zinc-800 bg-zinc-950 transition-all duration-300 hover:-translate-y-1 hover:border-zinc-600 hover:shadow-2xl hover:shadow-black/60">
    <a href="{{ route('product', $product) }}" class="relative block aspect-[4/3] overflow-hidden bg-zinc-900">
        @if ($product->image)
            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110">
        @else
            <div class="flex h-full items-center justify-center text-zinc-700"><i class="fa-solid fa-image text-4xl"></i></div>
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-transparent to-transparent opacity-80"></div>

        <div class="absolute left-3 top-3 flex gap-2">
            @if ($product->tag)
                <span class="badge bg-tactical-accent text-white">{{ $product->tag }}</span>
            @endif
            @unless ($product->isInStock())
                <span class="badge bg-zinc-800 text-zinc-300">Agotado</span>
            @endunless
        </div>
        @if ($product->video)
            <span class="absolute right-3 top-3 flex h-7 w-7 items-center justify-center rounded-full bg-black/60 text-[0.6rem] text-white backdrop-blur" title="Incluye vídeo"><i class="fa-solid fa-play"></i></span>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-5">
        <div class="mb-2 flex items-center justify-between text-[0.65rem] font-bold uppercase tracking-[0.18em]">
            <span class="text-zinc-500">{{ $product->category }}</span>
            <span class="font-mono text-tactical-olive">{{ $product->steel }}</span>
        </div>
        <h3 class="mb-2 font-display text-lg font-extrabold uppercase leading-tight tracking-wide text-white">
            <a href="{{ route('product', $product) }}" class="after:absolute after:inset-0">{{ $product->name }}</a>
        </h3>
        <p class="mb-5 line-clamp-2 flex-1 text-sm text-zinc-500">{{ $product->short_description }}</p>
        <div class="flex items-end justify-between border-t border-zinc-800/80 pt-4">
            <span class="font-display text-2xl font-black text-white">{{ number_format($product->price, 2, ',', '.') }}<span class="ml-0.5 text-base text-zinc-400">€</span></span>
            <span class="flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-zinc-500 transition-colors group-hover:text-tactical-accent">Ver ficha <i class="fa-solid fa-arrow-right transition-transform group-hover:translate-x-1"></i></span>
        </div>
    </div>
</article>
