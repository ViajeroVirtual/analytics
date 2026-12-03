<nav class="panel h-fit p-2 lg:sticky lg:top-28">
    @foreach ([
        ['route' => 'profile.edit', 'icon' => 'fa-id-card', 'label' => 'Mis datos', 'active' => request()->routeIs('profile.*')],
        ['route' => 'orders.index', 'icon' => 'fa-box-archive', 'label' => 'Mis pedidos', 'active' => request()->routeIs('orders.*')],
        ['route' => 'cart.view', 'icon' => 'fa-cart-shopping', 'label' => 'Mi carrito', 'active' => false],
    ] as $item)
        <a href="{{ route($item['route']) }}" @class([
            'flex items-center gap-3 rounded-sm px-4 py-3 text-sm font-semibold transition-colors',
            'bg-zinc-800 text-white border-l-2 border-tactical-accent' => $item['active'],
            'text-zinc-400 hover:bg-zinc-900 hover:text-white' => ! $item['active'],
        ])>
            <i class="fa-solid {{ $item['icon'] }} w-4 {{ $item['active'] ? 'text-tactical-accent' : '' }}"></i> {{ $item['label'] }}
        </a>
    @endforeach
    @if (auth()->user()->is_admin)
        <a href="{{ url('/admin') }}" class="flex items-center gap-3 rounded-sm px-4 py-3 text-sm font-semibold text-zinc-400 hover:bg-zinc-900 hover:text-white">
            <i class="fa-solid fa-chart-line w-4"></i> Panel de administración
        </a>
    @endif
</nav>
