@php
    $cartCount = auth()->user()?->cartCount() ?? 0;
    $navLinks = [
        ['route' => 'home', 'label' => 'Inicio', 'active' => request()->routeIs('home')],
        ['route' => 'catalog', 'label' => 'Catálogo', 'active' => request()->routeIs('catalog', 'product')],
        ['route' => 'contact', 'label' => 'Contacto', 'active' => request()->routeIs('contact')],
    ];
@endphp

<nav class="fixed inset-x-0 top-0 z-50 border-b border-zinc-800/80 bg-tactical-dark/85 backdrop-blur-xl">
    <div class="h-0.5 w-full bg-gradient-to-r from-transparent via-tactical-accent to-transparent opacity-70"></div>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-[78px] items-center justify-between gap-6">
            <a href="{{ route('home') }}" class="group flex shrink-0 items-center gap-3" aria-label="Apex Cutlery, ir al inicio">
                <img src="{{ asset('images/logo-mark.png') }}" alt="" class="h-11 w-auto transition-transform duration-300 group-hover:scale-105">
                <span class="flex flex-col leading-none">
                    <span class="font-display text-xl font-black tracking-[0.12em] text-white">APEX</span>
                    <span class="text-[0.6rem] font-bold uppercase tracking-[0.45em] text-tactical-accent">Cutlery</span>
                </span>
            </a>

            <div class="hidden items-center gap-9 md:flex">
                @foreach ($navLinks as $link)
                    <a href="{{ route($link['route']) }}" @class(['nav-link', 'is-active' => $link['active']])>{{ $link['label'] }}</a>
                @endforeach
            </div>

            <div class="hidden items-center gap-5 md:flex">
                <form action="{{ route('catalog') }}" method="GET" class="relative hidden lg:block" role="search">
                    <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs text-zinc-500"></i>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar en el arsenal…" aria-label="Buscar productos"
                        class="w-52 rounded-sm border border-zinc-800 bg-zinc-900/70 py-2 pl-8 pr-3 text-xs text-white placeholder:text-zinc-500 transition-all focus:w-64 focus:border-tactical-accent focus:outline-none">
                </form>

                @auth
                    <div class="relative" data-dropdown>
                        <button type="button" data-dropdown-trigger class="flex items-center gap-2 text-zinc-300 transition-colors hover:text-white">
                            <span class="flex h-8 w-8 items-center justify-center rounded-sm border border-zinc-700 bg-zinc-900 font-display text-xs font-black text-tactical-accent">
                                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden max-w-28 truncate text-xs font-bold uppercase tracking-widest xl:block">{{ auth()->user()->name }}</span>
                            <i class="fa-solid fa-chevron-down text-[0.6rem]"></i>
                        </button>
                        <div data-dropdown-panel class="absolute right-0 mt-3 hidden w-56 overflow-hidden rounded-sm border border-zinc-800 bg-zinc-950 shadow-2xl shadow-black/70">
                            <div class="border-b border-zinc-800 px-4 py-3">
                                <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                                <p class="truncate text-xs text-zinc-500">{{ auth()->user()->email }}</p>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-zinc-300 hover:bg-zinc-900 hover:text-white"><i class="fa-regular fa-id-card w-4 text-tactical-accent"></i> Mi cuenta</a>
                            <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-zinc-300 hover:bg-zinc-900 hover:text-white"><i class="fa-solid fa-box-archive w-4 text-tactical-accent"></i> Mis pedidos</a>
                            @if (auth()->user()->is_admin)
                                <a href="{{ url('/admin') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-zinc-300 hover:bg-zinc-900 hover:text-white"><i class="fa-solid fa-chart-line w-4 text-tactical-accent"></i> Panel de administración</a>
                            @endif
                            <form action="{{ route('logout') }}" method="POST" class="border-t border-zinc-800">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-3 px-4 py-2.5 text-left text-sm text-zinc-400 hover:bg-zinc-900 hover:text-red-400"><i class="fa-solid fa-right-from-bracket w-4"></i> Cerrar sesión</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-bold uppercase tracking-widest text-zinc-300 transition-colors hover:text-white">
                        <i class="fa-regular fa-user mr-1.5"></i> Entrar
                    </a>
                @endauth

                <a href="{{ route('cart.view') }}" class="relative flex h-10 w-10 items-center justify-center rounded-sm border border-zinc-800 bg-zinc-900/70 text-zinc-300 transition-colors hover:border-tactical-accent hover:text-white" title="Ver carrito" aria-label="Carrito ({{ $cartCount }})">
                    <i class="fa-solid fa-cart-shopping"></i>
                    @if ($cartCount > 0)
                        <span class="absolute -right-2 -top-2 flex h-5 min-w-5 items-center justify-center rounded-full bg-tactical-accent px-1 font-mono text-[0.65rem] font-bold text-white ring-2 ring-tactical-dark">{{ $cartCount }}</span>
                    @endif
                </a>
            </div>

            <div class="flex items-center gap-4 md:hidden">
                <a href="{{ route('cart.view') }}" class="relative text-zinc-300" aria-label="Carrito">
                    <i class="fa-solid fa-cart-shopping text-xl"></i>
                    @if ($cartCount > 0)
                        <span class="absolute -right-2.5 -top-2 flex h-5 min-w-5 items-center justify-center rounded-full bg-tactical-accent px-1 font-mono text-[0.65rem] font-bold text-white">{{ $cartCount }}</span>
                    @endif
                </a>
                <button id="mobile-menu-btn" type="button" class="text-zinc-300 hover:text-white" aria-expanded="false" aria-label="Abrir menú">
                    <i class="fa-solid fa-bars text-2xl"></i>
                </button>
            </div>
        </div>
    </div>

    <div id="mobile-menu" class="hidden border-t border-zinc-800 bg-zinc-950 md:hidden">
        <div class="space-y-1 px-4 py-4">
            <form action="{{ route('catalog') }}" method="GET" class="mb-3">
                <input type="search" name="q" placeholder="Buscar en el arsenal…" class="form-input">
            </form>
            @foreach ($navLinks as $link)
                <a href="{{ route($link['route']) }}" @class(['block rounded-sm px-3 py-2.5 text-sm font-bold uppercase tracking-widest', 'bg-zinc-900 text-white border-l-2 border-tactical-accent' => $link['active'], 'text-zinc-400' => ! $link['active']])>{{ $link['label'] }}</a>
            @endforeach
            <div class="mt-3 space-y-1 border-t border-zinc-800 pt-3">
                @auth
                    <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-sm text-zinc-300">Mi cuenta</a>
                    <a href="{{ route('orders.index') }}" class="block px-3 py-2 text-sm text-zinc-300">Mis pedidos</a>
                    @if (auth()->user()->is_admin)
                        <a href="{{ url('/admin') }}" class="block px-3 py-2 text-sm text-zinc-300">Panel de administración</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="block w-full px-3 py-2 text-left text-sm text-red-400">Cerrar sesión</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-3 py-2 text-sm text-zinc-300">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="block px-3 py-2 text-sm text-zinc-300">Crear cuenta</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
