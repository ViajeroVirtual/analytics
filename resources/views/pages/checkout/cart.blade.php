@extends('layouts.app')

@section('title', 'Carrito')

@section('content')
    @include('partials.checkout-steps', ['currentStep' => 1])

    <div class="mx-auto max-w-7xl px-4 pb-10 sm:px-6 lg:px-8">
        <h1 class="mb-10 font-display text-4xl font-black uppercase tracking-tight text-white">Tu <span class="text-tactical-accent">arsenal</span></h1>

        @if ($cartItems->isNotEmpty())
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-3">
                <div class="space-y-4 lg:col-span-2">
                    @foreach ($cartItems as $item)
                        <article class="panel flex flex-col gap-5 p-4 sm:flex-row sm:items-center">
                            <a href="{{ route('product', $item->product) }}" class="block aspect-[4/3] w-full shrink-0 overflow-hidden rounded-sm bg-zinc-900 sm:w-36">
                                <img src="{{ asset($item->product->image) }}" alt="{{ $item->product->name }}" class="h-full w-full object-cover">
                            </a>
                            <div class="flex-1">
                                <p class="text-[0.65rem] font-bold uppercase tracking-[0.18em] text-zinc-500">{{ $item->product->category }} · <span class="font-mono text-tactical-olive">{{ $item->product->steel }}</span></p>
                                <h2 class="mt-1 font-display text-lg font-extrabold uppercase text-white"><a href="{{ route('product', $item->product) }}" class="hover:text-tactical-accent">{{ $item->product->name }}</a></h2>
                                <p class="mt-1 text-sm text-zinc-500">{{ number_format($item->product->price, 2, ',', '.') }}€ / ud.</p>
                            </div>
                            <div class="flex items-center justify-between gap-6 sm:justify-end">
                                <form action="{{ route('cart.update', $item) }}" method="POST" class="flex h-10 items-center rounded-sm border border-zinc-700 bg-zinc-950">
                                    @csrf
                                    @method('PATCH')
                                    <button type="button" data-qty-step="-1" data-qty-target="qty-{{ $item->id }}" data-qty-autosubmit class="h-full w-9 text-zinc-400 hover:text-tactical-accent" aria-label="Quitar uno"><i class="fa-solid fa-minus text-xs"></i></button>
                                    <input type="number" id="qty-{{ $item->id }}" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ min(20, $item->product->stock) }}" onchange="this.form.requestSubmit()" class="h-full w-10 bg-transparent text-center font-mono text-sm font-bold text-white focus:outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none" aria-label="Cantidad">
                                    <button type="button" data-qty-step="1" data-qty-target="qty-{{ $item->id }}" data-qty-autosubmit class="h-full w-9 text-zinc-400 hover:text-tactical-accent" aria-label="Añadir uno"><i class="fa-solid fa-plus text-xs"></i></button>
                                </form>
                                <p class="w-24 text-right font-display text-xl font-black text-white">{{ number_format($item->subtotal(), 2, ',', '.') }}€</p>
                                <form action="{{ route('cart.remove', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="flex h-9 w-9 items-center justify-center rounded-sm text-zinc-500 hover:bg-red-950/50 hover:text-red-400" title="Eliminar" aria-label="Eliminar {{ $item->product->name }}"><i class="fa-solid fa-trash-can"></i></button>
                                </form>
                            </div>
                        </article>
                    @endforeach

                    <a href="{{ route('catalog') }}" class="btn btn-ghost px-0"><i class="fa-solid fa-arrow-left"></i> Seguir comprando</a>
                </div>

                @include('partials.order-summary', [
                    'subtotal' => $subtotal,
                    'shippingCost' => $shippingCost,
                    'total' => $total,
                    'amountForFreeShipping' => $amountForFreeShipping,
                    'action' => ['url' => route('checkout.show'), 'label' => 'Proceder al pago'],
                ])
            </div>
        @else
            <div class="panel flex flex-col items-center px-6 py-24 text-center">
                <i class="fa-solid fa-box-open mb-6 text-6xl text-zinc-700"></i>
                <h2 class="font-display text-2xl font-black uppercase text-white">Arsenal vacío</h2>
                <p class="mt-2 text-zinc-400">No has seleccionado ningún equipo todavía.</p>
                <a href="{{ route('catalog') }}" class="btn btn-primary mt-8">Ir al catálogo</a>
            </div>
        @endif
    </div>
@endsection
