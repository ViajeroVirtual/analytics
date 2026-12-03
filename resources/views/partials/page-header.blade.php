<header class="relative overflow-hidden border-b border-zinc-800 bg-grid">
    <div class="absolute inset-0 bg-gradient-to-b from-tactical-dark/40 via-tactical-dark/80 to-tactical-dark"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        @if (filled($eyebrow ?? null))
            <p class="eyebrow mb-4">{{ $eyebrow }}</p>
        @endif
        <h1 class="font-display text-4xl font-black uppercase tracking-tight text-white sm:text-5xl">
            {{ $title }} @if (filled($highlight ?? null))<span class="text-tactical-accent">{{ $highlight }}</span>@endif
        </h1>
        @if (filled($subtitle ?? null))
            <p class="mt-4 max-w-2xl text-zinc-400">{{ $subtitle }}</p>
        @endif
    </div>
</header>
