@extends('layouts.app')

@section('title', 'Mis pedidos')

@section('content')
    @include('partials.page-header', ['eyebrow' => 'Mi cuenta', 'title' => 'Historial de', 'highlight' => 'pedidos'])

    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 py-10 sm:px-6 lg:grid-cols-4 lg:px-8">
        @include('partials.account-nav')

        <section class="lg:col-span-3">
            @forelse ($orders as $order)
                <a href="{{ route('orders.show', $order) }}" class="panel group mb-4 flex flex-col gap-5 p-5 transition-colors hover:border-zinc-600 sm:flex-row sm:items-center">
                    <div class="flex -space-x-3">
                        @foreach ($order->items->take(3) as $item)
                            @if ($item->product?->image)
                                <img src="{{ asset($item->product->image) }}" alt="" class="h-14 w-14 rounded-sm border-2 border-zinc-900 object-cover">
                            @else
                                <span class="flex h-14 w-14 items-center justify-center rounded-sm border-2 border-zinc-900 bg-zinc-800 text-zinc-600"><i class="fa-solid fa-box"></i></span>
                            @endif
                        @endforeach
                    </div>
                    <div class="flex-1">
                        <p class="font-mono text-sm font-bold text-white">{{ $order->reference }}</p>
                        <p class="text-xs text-zinc-500">{{ $order->created_at->translatedFormat('d M Y · H:i') }} · {{ $order->items_count }} {{ $order->items_count === 1 ? 'producto' : 'productos' }}</p>
                    </div>
                    @include('partials.order-status', ['status' => $order->status])
                    <p class="w-28 text-right font-display text-xl font-black text-white">{{ number_format($order->total, 2, ',', '.') }}€</p>
                    <i class="fa-solid fa-chevron-right hidden text-zinc-600 transition-transform group-hover:translate-x-1 group-hover:text-tactical-accent sm:block"></i>
                </a>
            @empty
                <div class="panel flex flex-col items-center px-6 py-20 text-center">
                    <i class="fa-solid fa-box-archive mb-6 text-5xl text-zinc-700"></i>
                    <h2 class="font-display text-2xl font-black uppercase text-white">Sin pedidos todavía</h2>
                    <p class="mt-2 text-zinc-400">Cuando completes tu primera compra aparecerá aquí con su estado de envío.</p>
                    <a href="{{ route('catalog') }}" class="btn btn-primary mt-8">Explorar catálogo</a>
                </div>
            @endforelse

            {{ $orders->links('partials.pagination') }}
        </section>
    </div>
@endsection
