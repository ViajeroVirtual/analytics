@props(['heading', 'subheading', 'backdrop'])

<div class="relative flex min-h-[calc(100vh-5rem)] items-center justify-center overflow-hidden px-4 py-16">
    <div class="absolute inset-0">
        <img src="{{ asset('images/'.$backdrop) }}" alt="" class="h-full w-full object-cover opacity-20 grayscale">
        <div class="absolute inset-0 bg-gradient-to-b from-tactical-dark via-tactical-dark/90 to-tactical-dark"></div>
        <div class="absolute inset-0 bg-grid opacity-30"></div>
    </div>
    <div class="fade-in relative w-full max-w-md">
        <div class="mb-8 text-center">
            <img src="{{ asset('images/logo-mark.png') }}" alt="" class="mx-auto mb-5 h-16 w-auto">
            <h1 class="font-display text-3xl font-black uppercase tracking-tight text-white">{{ $heading }}</h1>
            <p class="mt-2 text-sm text-zinc-400">{{ $subheading }}</p>
        </div>
        <div class="panel corner-frame bg-zinc-950/90 p-8">
            {{ $slot }}
        </div>
    </div>
</div>
