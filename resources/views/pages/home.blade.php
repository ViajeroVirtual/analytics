@extends('layouts.app')

@section('content')
    {{-- Hero --}}
    <header class="relative -mt-20 flex min-h-[92vh] items-center overflow-hidden pt-20">
        <div class="absolute inset-0">
            <img src="{{ asset('images/Fondo de Inicio.png') }}" alt="" class="h-full w-full object-cover object-[70%_center] opacity-50 contrast-125 grayscale" />
            <div class="absolute inset-0 bg-gradient-to-r from-tactical-dark via-tactical-dark/85 to-tactical-dark/10"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-tactical-dark via-transparent to-tactical-dark/40"></div>
            <div class="absolute inset-0 bg-grid opacity-40 [mask-image:linear-gradient(to_right,black,transparent_60%)]"></div>
        </div>

        <div class="relative mx-auto w-full max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="fade-in max-w-3xl">
                <span class="mb-8 inline-flex items-center gap-3 rounded-sm border border-zinc-700 bg-zinc-950/70 px-3 py-1.5 backdrop-blur">
                    <span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-tactical-accent opacity-75"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-tactical-accent"></span></span>
                    <span class="text-xs font-bold uppercase tracking-[0.25em] text-zinc-200">Nueva colección {{ date('Y') }}</span>
                </span>

                <h1 class="font-display text-5xl font-black uppercase leading-[0.95] tracking-tight text-white sm:text-7xl lg:text-8xl">
                    Forjados para la
                    <span class="block bg-gradient-to-r from-tactical-accent via-red-500 to-amber-500 bg-clip-text text-transparent">acción real</span>
                </h1>

                <p class="mt-8 max-w-xl text-lg font-light leading-relaxed text-zinc-300">
                    Herramientas de corte de grado militar, diseñadas para sobrevivir a los entornos más extremos. Cuchillería de alto rendimiento sin compromisos.
                </p>

                <div class="mt-10 flex flex-col gap-4 sm:flex-row">
                    <a href="{{ route('catalog') }}" class="btn btn-primary px-8 py-4">Explorar catálogo <i class="fa-solid fa-arrow-right"></i></a>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-secondary px-8 py-4">Crear cuenta</a>
                    @endguest
                </div>

                <dl class="mt-16 grid max-w-lg grid-cols-3 gap-6 border-t border-zinc-800 pt-8">
                    <div>
                        <dt class="text-[0.65rem] font-bold uppercase tracking-[0.2em] text-zinc-500">Modelos</dt>
                        <dd class="mt-1 font-display text-3xl font-black text-white">{{ $categories->sum('products_count') }}</dd>
                    </div>
                    <div>
                        <dt class="text-[0.65rem] font-bold uppercase tracking-[0.2em] text-zinc-500">Aceros</dt>
                        <dd class="mt-1 font-display text-3xl font-black text-white">{{ $steelsCount }}</dd>
                    </div>
                    <div>
                        <dt class="text-[0.65rem] font-bold uppercase tracking-[0.2em] text-zinc-500">Garantía</dt>
                        <dd class="mt-1 font-display text-3xl font-black text-white">∞</dd>
                    </div>
                </dl>
            </div>
        </div>

        <a href="#categorias" class="absolute bottom-8 left-1/2 hidden -translate-x-1/2 flex-col items-center gap-2 text-[0.6rem] font-bold uppercase tracking-[0.3em] text-zinc-500 hover:text-white md:flex">
            Descubrir <i class="fa-solid fa-chevron-down animate-bounce"></i>
        </a>
    </header>

    {{-- Barra de confianza --}}
    <section class="border-y border-zinc-800 bg-zinc-950/80 backdrop-blur">
        <div class="mx-auto grid max-w-7xl grid-cols-2 divide-zinc-800 px-4 sm:px-6 md:grid-cols-4 md:divide-x lg:px-8">
            @foreach ([
                ['icon' => 'fa-truck-fast', 'title' => 'Envío 24/48h', 'text' => 'Gratis desde 100€'],
                ['icon' => 'fa-shield-halved', 'title' => 'Garantía de por vida', 'text' => 'Materiales y defectos'],
                ['icon' => 'fa-fire-flame-curved', 'title' => 'Acero premium', 'text' => 'D2, S35VN, M390…'],
                ['icon' => 'fa-rotate-left', 'title' => '30 días', 'text' => 'Devolución sin preguntas'],
            ] as $perk)
                <div class="flex items-center gap-4 py-6 md:px-6 md:first:pl-0">
                    <i class="fa-solid {{ $perk['icon'] }} text-2xl text-tactical-accent"></i>
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-white">{{ $perk['title'] }}</h3>
                        <p class="text-xs text-zinc-500">{{ $perk['text'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Categorías --}}
    <section id="categorias" class="mx-auto max-w-7xl scroll-mt-24 px-4 py-24 sm:px-6 lg:px-8">
        <div class="mb-12 flex flex-col justify-between gap-4 md:flex-row md:items-end">
            <div>
                <p class="eyebrow mb-3">Elige tu misión</p>
                <h2 class="section-title">Categorías del arsenal</h2>
            </div>
            <a href="{{ route('catalog') }}" class="btn btn-ghost px-0">Ver todo el catálogo <i class="fa-solid fa-arrow-right"></i></a>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($categories as $category)
                <a href="{{ route('catalog', ['categories' => [$category->category]]) }}" class="group corner-frame relative flex aspect-[3/4] flex-col justify-end overflow-hidden rounded-sm border border-zinc-800 bg-zinc-900 p-6">
                    @if ($categoryCovers->has($category->category))
                        <img src="{{ asset($categoryCovers[$category->category]) }}" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover opacity-60 grayscale transition-all duration-700 group-hover:scale-110 group-hover:opacity-80 group-hover:grayscale-0">
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent"></div>
                    <div class="relative">
                        <p class="font-mono text-xs text-tactical-accent">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} / {{ $category->products_count }} modelos</p>
                        <h3 class="mt-2 font-display text-2xl font-black uppercase leading-tight text-white">{{ $category->category }}</h3>
                        <p class="mt-3 flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-zinc-400 transition-colors group-hover:text-white">
                            Desde {{ number_format($category->min_price, 2, ',', '.') }}€ <i class="fa-solid fa-arrow-right transition-transform group-hover:translate-x-1"></i>
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Producto estrella --}}
    @if ($spotlightProduct)
        <section class="relative overflow-hidden border-y border-zinc-800 bg-zinc-950">
            <div class="absolute inset-0 bg-dots opacity-60"></div>
            <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-20 sm:px-6 lg:grid-cols-2 lg:px-8">
                <div class="corner-frame overflow-hidden rounded-sm border border-zinc-800 bg-black">
                    @if ($spotlightProduct->video)
                        <video src="{{ asset($spotlightProduct->video) }}" poster="{{ asset($spotlightProduct->image) }}" class="aspect-video w-full object-cover" autoplay muted playsinline></video>
                    @else
                        <img src="{{ asset($spotlightProduct->image) }}" alt="{{ $spotlightProduct->name }}" class="aspect-video w-full object-cover">
                    @endif
                </div>
                <div>
                    <p class="eyebrow mb-4">Pieza destacada</p>
                    <h2 class="font-display text-4xl font-black uppercase tracking-tight text-white sm:text-5xl">{{ $spotlightProduct->name }}</h2>
                    <p class="mt-5 leading-relaxed text-zinc-400">{{ $spotlightProduct->description }}</p>
                    <dl class="mt-8 grid grid-cols-3 gap-px overflow-hidden rounded-sm border border-zinc-800 bg-zinc-800">
                        @foreach (collect($spotlightProduct->specs)->take(3) as $label => $value)
                            <div class="bg-zinc-950 p-4">
                                <dt class="text-[0.6rem] font-bold uppercase tracking-[0.2em] text-zinc-500">{{ $label }}</dt>
                                <dd class="mt-1 font-mono text-sm text-white">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    <div class="mt-8 flex flex-wrap items-center gap-6">
                        <span class="font-display text-4xl font-black text-white">{{ number_format($spotlightProduct->price, 2, ',', '.') }}€</span>
                        <a href="{{ route('product', $spotlightProduct) }}" class="btn btn-primary">Ver ficha táctica <i class="fa-solid fa-crosshairs"></i></a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Destacados --}}
    <section class="mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8">
        <div class="mb-12 flex flex-col justify-between gap-4 md:flex-row md:items-end">
            <div>
                <p class="eyebrow mb-3">Selección del equipo</p>
                <h2 class="section-title">Los más buscados</h2>
            </div>
            <a href="{{ route('catalog', ['sort' => 'newest']) }}" class="btn btn-ghost px-0">Ver novedades <i class="fa-solid fa-arrow-right"></i></a>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($featuredProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </section>

    {{-- Llamada a la acción --}}
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-sm border border-red-900/50 bg-gradient-to-br from-red-950/60 via-zinc-950 to-zinc-950 px-8 py-14 sm:px-14">
            <i class="fa-solid fa-crosshairs pointer-events-none absolute -right-10 -top-10 rotate-12 text-[14rem] text-red-900/20"></i>
            <div class="relative flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
                <div>
                    <h2 class="font-display text-3xl font-black uppercase tracking-tight text-white sm:text-4xl">¿Dudas sobre qué acero elegir?</h2>
                    <p class="mt-3 max-w-xl text-zinc-400">Nuestros operadores te asesoran según el uso: supervivencia, EDC, defensa o colección. Respuesta en menos de 24 horas.</p>
                </div>
                <a href="{{ route('contact') }}" class="btn btn-primary shrink-0 px-8 py-4">Hablar con un experto <i class="fa-solid fa-headset"></i></a>
            </div>
        </div>
    </section>
@endsection
