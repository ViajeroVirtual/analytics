@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <nav class="mb-8 flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-[0.15em] text-zinc-500" aria-label="Migas de pan">
            <a href="{{ route('home') }}" class="hover:text-white">Inicio</a>
            <i class="fa-solid fa-chevron-right text-[0.55rem] text-zinc-700"></i>
            <a href="{{ route('catalog') }}" class="hover:text-white">Catálogo</a>
            <i class="fa-solid fa-chevron-right text-[0.55rem] text-zinc-700"></i>
            <a href="{{ route('catalog', ['categories' => [$product->category]]) }}" class="hover:text-white">{{ $product->category }}</a>
            <i class="fa-solid fa-chevron-right text-[0.55rem] text-zinc-700"></i>
            <span class="text-tactical-accent">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 gap-12 lg:grid-cols-2">
            {{-- Galería --}}
            <div class="fade-in lg:sticky lg:top-28 lg:self-start">
                <div data-media-stage class="corner-frame relative overflow-hidden rounded-sm border border-zinc-800 bg-zinc-950 bg-dots">
                    @if ($product->video)
                        <video data-media-item="video" src="{{ asset($product->video) }}" poster="{{ asset($product->image) }}" class="aspect-video w-full object-contain" autoplay muted playsinline disablepictureinpicture controlslist="nodownload noremoteplayback"></video>
                    @endif
                    @if ($product->image)
                        <img data-media-item="image" src="{{ asset($product->image) }}" alt="{{ $product->name }}" @class(['aspect-video w-full object-contain', 'hidden' => $product->video])>
                    @endif
                    @if (! $product->video && ! $product->image)
                        <div class="flex aspect-video flex-col items-center justify-center text-zinc-600">
                            <i class="fa-solid fa-image mb-3 text-4xl"></i>
                            <span class="text-xs font-bold uppercase tracking-widest">Sin medio visual</span>
                        </div>
                    @endif
                </div>

                @if ($product->video && $product->image)
                    <div class="mt-4 grid grid-cols-4 gap-3">
                        <button type="button" data-media-thumb="video" class="group relative aspect-video overflow-hidden rounded-sm border-2 border-tactical-accent bg-black">
                            <img src="{{ asset($product->image) }}" alt="" class="h-full w-full object-cover opacity-50">
                            <span class="absolute inset-0 flex items-center justify-center text-white"><i class="fa-solid fa-play"></i></span>
                        </button>
                        <button type="button" data-media-thumb="image" class="aspect-video overflow-hidden rounded-sm border-2 border-zinc-800 bg-black">
                            <img src="{{ asset($product->image) }}" alt="" class="h-full w-full object-cover">
                        </button>
                    </div>
                @endif
            </div>

            {{-- Información --}}
            <div class="fade-in-delay">
                <div class="mb-4 flex flex-wrap items-center gap-3">
                    @if ($product->tag)
                        <span class="badge bg-tactical-accent text-white">{{ $product->tag }}</span>
                    @endif
                    <span class="badge border border-zinc-700 text-zinc-300">{{ $product->category }}</span>
                    <span class="badge border border-zinc-700 font-mono text-tactical-olive">Acero {{ $product->steel }}</span>
                </div>

                <h1 class="font-display text-4xl font-black uppercase leading-none tracking-tight text-white sm:text-5xl">{{ $product->name }}</h1>
                <p class="mt-3 text-lg text-zinc-400">{{ $product->short_description }}</p>

                <div class="mt-8 flex items-end gap-4">
                    <p class="font-display text-5xl font-black text-white">{{ number_format($product->price, 2, ',', '.') }}<span class="text-3xl text-zinc-400">€</span></p>
                    <p class="pb-2 text-xs text-zinc-500">IVA incluido · {{ $product->price >= \App\Models\Order::FREE_SHIPPING_THRESHOLD ? 'Envío gratis' : 'Envío gratis desde 100€' }}</p>
                </div>

                <div class="mt-4 flex items-center gap-2 text-sm">
                    @if ($product->stock > 10)
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span><span class="text-emerald-400">En stock</span><span class="text-zinc-500">· sale hoy si pides antes de las 14:00</span>
                    @elseif ($product->stock > 0)
                        <span class="h-2 w-2 animate-pulse rounded-full bg-amber-500"></span><span class="text-amber-400">¡Últimas {{ $product->stock }} unidades!</span>
                    @else
                        <span class="h-2 w-2 rounded-full bg-zinc-600"></span><span class="text-zinc-400">Agotado temporalmente</span>
                    @endif
                </div>

                <p class="mt-8 leading-relaxed text-zinc-300">{{ $product->description }}</p>

                {{-- Compra --}}
                <div class="mt-10 border-y border-zinc-800 py-8">
                    @if (! $product->isInStock())
                        <button type="button" disabled class="btn btn-secondary w-full py-4">Sin stock</button>
                    @else
                        @auth
                            <form action="{{ route('cart.add', $product) }}" method="POST" class="flex flex-col gap-4 sm:flex-row">
                                @csrf
                                <div class="flex h-14 w-full items-center rounded-sm border border-zinc-700 bg-zinc-950 sm:w-36">
                                    <button type="button" data-qty-step="-1" data-qty-target="quantity" class="h-full w-11 text-zinc-400 hover:text-tactical-accent" aria-label="Quitar uno"><i class="fa-solid fa-minus"></i></button>
                                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ min(20, $product->stock) }}" class="h-full w-full bg-transparent text-center font-mono font-bold text-white focus:outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none" aria-label="Cantidad">
                                    <button type="button" data-qty-step="1" data-qty-target="quantity" class="h-full w-11 text-zinc-400 hover:text-tactical-accent" aria-label="Añadir uno"><i class="fa-solid fa-plus"></i></button>
                                </div>
                                <button type="submit" class="btn btn-primary h-14 flex-1 text-base">Añadir al arsenal <i class="fa-solid fa-cart-plus"></i></button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary h-14 w-full text-base">Inicia sesión para comprar <i class="fa-solid fa-lock"></i></a>
                            <p class="mt-3 text-center text-xs text-zinc-500">¿Nuevo por aquí? <a href="{{ route('register') }}" class="font-semibold text-tactical-accent hover:underline">Crea tu cuenta en 30 segundos</a></p>
                        @endauth
                    @endif

                    <div class="mt-6 grid grid-cols-3 gap-3 text-center text-[0.65rem] font-bold uppercase tracking-widest text-zinc-500">
                        <div class="rounded-sm border border-zinc-800 py-3"><i class="fa-solid fa-truck-fast mb-1.5 block text-base text-tactical-accent"></i>24/48h</div>
                        <div class="rounded-sm border border-zinc-800 py-3"><i class="fa-solid fa-shield-halved mb-1.5 block text-base text-tactical-accent"></i>Garantía</div>
                        <div class="rounded-sm border border-zinc-800 py-3"><i class="fa-solid fa-lock mb-1.5 block text-base text-tactical-accent"></i>Pago seguro</div>
                    </div>
                </div>

                {{-- Especificaciones --}}
                @if (filled($product->specs))
                    <h2 class="mb-4 mt-10 flex items-center gap-3 font-display text-xl font-black uppercase text-white"><i class="fa-solid fa-clipboard-list text-tactical-accent"></i> Especificaciones tácticas</h2>
                    <dl class="divide-y divide-zinc-800 rounded-sm border border-zinc-800">
                        <div class="flex justify-between px-4 py-3">
                            <dt class="text-xs font-bold uppercase tracking-widest text-zinc-500">Acero</dt>
                            <dd class="font-mono text-sm text-white">{{ $product->steel }}</dd>
                        </div>
                        @foreach ($product->specs as $label => $value)
                            <div class="flex justify-between px-4 py-3 odd:bg-zinc-900/40">
                                <dt class="text-xs font-bold uppercase tracking-widest text-zinc-500">{{ $label }}</dt>
                                <dd class="font-mono text-sm text-white">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif
            </div>
        </div>

        @if ($relatedProducts->isNotEmpty())
            <section class="mt-24">
                <p class="eyebrow mb-3">Misma categoría</p>
                <h2 class="section-title mb-10">También te puede interesar</h2>
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($relatedProducts as $related)
                        @include('partials.product-card', ['product' => $related])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
