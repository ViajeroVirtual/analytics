@extends('layouts.app')

@section('title', 'Pedido '.$order->reference)

@section('content')
    @if ($justPlaced)
        @include('partials.checkout-steps', ['currentStep' => 3])
    @endif

    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        @if ($justPlaced)
            <div class="fade-in corner-frame relative mb-10 overflow-hidden rounded-sm border border-emerald-800/60 bg-gradient-to-br from-emerald-950/50 to-zinc-950 p-8 text-center sm:p-12">
                <div class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full border-2 border-emerald-500 bg-emerald-950 text-3xl text-emerald-400 shadow-[0_0_40px_-5px_rgba(16,185,129,0.6)]"><i class="fa-solid fa-check"></i></div>
                <h1 class="font-display text-3xl font-black uppercase text-white sm:text-4xl">Misión cumplida</h1>
                <p class="mx-auto mt-3 max-w-lg text-zinc-300">Agente {{ auth()->user()->name }}, tu pedido ha sido autorizado. El paquete se está preparando para el despliegue a tus coordenadas.</p>
            </div>
        @endif

        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <a href="{{ route('orders.index') }}" class="mb-3 inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-zinc-500 hover:text-white"><i class="fa-solid fa-arrow-left"></i> Mis pedidos</a>
                <h2 class="font-display text-3xl font-black uppercase text-white">Pedido <span class="font-mono text-tactical-accent">{{ $order->reference }}</span></h2>
                <p class="mt-1 text-sm text-zinc-500">Realizado el {{ $order->created_at->translatedFormat('d \d\e F \d\e Y, H:i') }}</p>
            </div>
            @include('partials.order-status', ['status' => $order->status])
        </div>

        {{-- Seguimiento --}}
        <section class="panel mb-8 p-6 sm:p-8">
            <h3 class="mb-8 text-xs font-bold uppercase tracking-[0.2em] text-zinc-400">Estado del envío</h3>
            @if ($order->status === \App\Enums\OrderStatus::Cancelled)
                <p class="flex items-center gap-3 text-red-300"><i class="fa-solid fa-ban"></i> Este pedido fue cancelado.</p>
            @else
                <ol class="grid grid-cols-4">
                    @foreach ([\App\Enums\OrderStatus::Pending, \App\Enums\OrderStatus::Processing, \App\Enums\OrderStatus::Shipped, \App\Enums\OrderStatus::Delivered] as $step)
                        @php $isDone = $order->status->step() >= $step->step(); @endphp
                        <li class="relative flex flex-col items-center text-center">
                            @unless ($loop->last)
                                <span @class(['absolute left-1/2 top-5 h-0.5 w-full', 'bg-tactical-accent' => $order->status->step() > $step->step(), 'bg-zinc-800' => $order->status->step() <= $step->step()])></span>
                            @endunless
                            <span @class([
                                'relative z-10 flex h-10 w-10 items-center justify-center rounded-full border-2',
                                'border-tactical-accent bg-tactical-accent text-white' => $isDone,
                                'border-zinc-700 bg-zinc-900 text-zinc-600' => ! $isDone,
                                'ring-4 ring-tactical-accent/25' => $order->status === $step,
                            ])><i class="fa-solid {{ $step->icon() }} text-sm"></i></span>
                            <span @class(['mt-3 text-[0.65rem] font-bold uppercase tracking-widest sm:text-xs', 'text-white' => $isDone, 'text-zinc-600' => ! $isDone])>{{ $step->label() }}</span>
                        </li>
                    @endforeach
                </ol>
                @if ($order->tracking_number)
                    <p class="mt-8 text-center text-sm text-zinc-400">Número de seguimiento: <span class="font-mono text-white">{{ $order->tracking_number }}</span></p>
                @endif
            @endif
        </section>

        <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
            <section class="panel md:col-span-2">
                <h3 class="border-b border-zinc-800 px-6 py-4 text-xs font-bold uppercase tracking-[0.2em] text-zinc-400">Productos</h3>
                <ul class="divide-y divide-zinc-800">
                    @foreach ($order->items as $item)
                        <li class="flex items-center gap-4 px-6 py-4">
                            @if ($item->product?->image)
                                <img src="{{ asset($item->product->image) }}" alt="" class="h-14 w-16 rounded-sm object-cover">
                            @endif
                            <div class="flex-1">
                                @if ($item->product)
                                    <a href="{{ route('product', $item->product) }}" class="font-semibold text-white hover:text-tactical-accent">{{ $item->product_name }}</a>
                                @else
                                    <span class="font-semibold text-white">{{ $item->product_name }}</span>
                                @endif
                                <p class="text-xs text-zinc-500">{{ $item->quantity }} × {{ number_format($item->unit_price, 2, ',', '.') }}€</p>
                            </div>
                            <span class="font-mono text-white">{{ number_format($item->subtotal, 2, ',', '.') }}€</span>
                        </li>
                    @endforeach
                </ul>
                <dl class="space-y-2 border-t border-zinc-800 px-6 py-5 text-sm">
                    <div class="flex justify-between text-zinc-400"><dt>Subtotal</dt><dd class="font-mono text-white">{{ number_format($order->subtotal, 2, ',', '.') }}€</dd></div>
                    <div class="flex justify-between text-zinc-400"><dt>Envío</dt><dd class="font-mono text-white">{{ (float) $order->shipping_cost > 0 ? number_format($order->shipping_cost, 2, ',', '.').'€' : 'Gratis' }}</dd></div>
                    <div class="flex justify-between pt-2 text-base"><dt class="font-bold uppercase tracking-widest text-white">Total</dt><dd class="font-display text-2xl font-black text-white">{{ number_format($order->total, 2, ',', '.') }}€</dd></div>
                </dl>
            </section>

            <section class="space-y-6">
                <div class="panel p-6">
                    <h3 class="mb-4 text-xs font-bold uppercase tracking-[0.2em] text-zinc-400"><i class="fa-solid fa-location-dot mr-2 text-tactical-accent"></i>Envío a</h3>
                    <address class="text-sm not-italic leading-relaxed text-zinc-300">
                        {{ $order->shipping_name }}<br>
                        {{ $order->shipping_address }}<br>
                        {{ $order->shipping_postal_code }} {{ $order->shipping_city }}
                        @if ($order->shipping_phone)<br><span class="text-zinc-500">{{ $order->shipping_phone }}</span>@endif
                    </address>
                </div>
                <div class="panel p-6">
                    <h3 class="mb-4 text-xs font-bold uppercase tracking-[0.2em] text-zinc-400"><i class="fa-solid fa-credit-card mr-2 text-tactical-accent"></i>Pago</h3>
                    <p class="font-mono text-sm text-zinc-300">•••• •••• •••• {{ $order->card_last_four }}</p>
                </div>
            </section>
        </div>
    </div>
@endsection
