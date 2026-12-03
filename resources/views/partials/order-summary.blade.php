<aside class="h-fit lg:sticky lg:top-28">
    <div class="panel corner-frame p-6">
        <h2 class="mb-6 font-display text-lg font-black uppercase text-white">Resumen</h2>

        @isset($cartItems)
            <ul class="mb-6 space-y-3 border-b border-zinc-800 pb-6">
                @foreach ($cartItems as $item)
                    <li class="flex items-center gap-3 text-sm">
                        <img src="{{ asset($item->product->image) }}" alt="" class="h-10 w-12 rounded-sm object-cover">
                        <span class="flex-1 text-zinc-300">{{ $item->product->name }} <span class="text-zinc-600">×{{ $item->quantity }}</span></span>
                        <span class="font-mono text-zinc-300">{{ number_format($item->subtotal(), 2, ',', '.') }}€</span>
                    </li>
                @endforeach
            </ul>
        @endisset

        <dl class="space-y-3 text-sm">
            <div class="flex justify-between text-zinc-400"><dt>Subtotal</dt><dd class="font-mono text-white">{{ number_format($subtotal, 2, ',', '.') }}€</dd></div>
            <div class="flex justify-between text-zinc-400">
                <dt>Envío</dt>
                <dd class="font-mono {{ $shippingCost > 0 ? 'text-white' : 'font-bold text-emerald-400' }}">{{ $shippingCost > 0 ? number_format($shippingCost, 2, ',', '.').'€' : 'GRATIS' }}</dd>
            </div>
        </dl>

        @if (($amountForFreeShipping ?? 0) > 0)
            <div class="mt-5 rounded-sm border border-zinc-800 bg-zinc-950 p-3">
                <p class="text-xs text-zinc-400">Te faltan <span class="font-bold text-white">{{ number_format($amountForFreeShipping, 2, ',', '.') }}€</span> para el envío gratis.</p>
                <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-zinc-800">
                    <div class="h-full rounded-full bg-tactical-accent" style="width: {{ min(100, round($subtotal / \App\Models\Order::FREE_SHIPPING_THRESHOLD * 100)) }}%"></div>
                </div>
            </div>
        @endif

        <div class="mt-6 flex items-end justify-between border-t border-zinc-800 pt-6">
            <span class="text-xs font-bold uppercase tracking-widest text-zinc-400">Total</span>
            <span class="font-display text-3xl font-black text-white">{{ number_format($total, 2, ',', '.') }}€</span>
        </div>
        <p class="mt-1 text-right text-xs text-zinc-600">IVA incluido</p>

        @isset($action)
            <a href="{{ $action['url'] }}" class="btn btn-primary mt-6 w-full py-4">{{ $action['label'] }} <i class="fa-solid fa-arrow-right"></i></a>
        @endisset
        @isset($submitLabel)
            <button type="submit" form="checkout-form" class="btn btn-primary mt-6 w-full py-4">{{ $submitLabel }} <i class="fa-solid fa-lock"></i></button>
        @endisset

        <p class="mt-4 flex items-center justify-center gap-2 text-xs text-zinc-600"><i class="fa-solid fa-shield-halved"></i> Pago cifrado SSL de 256 bits</p>
    </div>
</aside>
