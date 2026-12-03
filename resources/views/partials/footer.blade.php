<footer class="content-layer mt-24 border-t border-zinc-800 bg-black/80">
    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-12 md:grid-cols-2 lg:grid-cols-4">
            <div>
                <a href="{{ route('home') }}" class="mb-6 flex items-center gap-3">
                    <img src="{{ asset('images/logo-mark.png') }}" alt="" class="h-12 w-auto">
                    <span class="flex flex-col leading-none">
                        <span class="font-display text-xl font-black tracking-[0.12em] text-white">APEX</span>
                        <span class="text-[0.6rem] font-bold uppercase tracking-[0.45em] text-tactical-accent">Cutlery</span>
                    </span>
                </a>
                <p class="text-sm leading-relaxed text-zinc-500">Equipamiento táctico de primera línea. Cuchillería forjada para profesionales, aventureros y coleccionistas exigentes.</p>
            </div>

            <div>
                <h4 class="mb-5 text-xs font-bold uppercase tracking-[0.25em] text-white">Navegación</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ route('home') }}" class="text-zinc-500 transition-colors hover:text-tactical-accent">Inicio</a></li>
                    <li><a href="{{ route('catalog') }}" class="text-zinc-500 transition-colors hover:text-tactical-accent">Catálogo completo</a></li>
                    <li><a href="{{ route('catalog', ['sort' => 'newest']) }}" class="text-zinc-500 transition-colors hover:text-tactical-accent">Novedades</a></li>
                    <li><a href="{{ route('contact') }}" class="text-zinc-500 transition-colors hover:text-tactical-accent">Contacto</a></li>
                </ul>
            </div>

            <div>
                <h4 class="mb-5 text-xs font-bold uppercase tracking-[0.25em] text-white">Soporte</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ route('contact') }}#faq" class="text-zinc-500 transition-colors hover:text-tactical-accent">Envíos y devoluciones</a></li>
                    <li><a href="{{ route('contact') }}#faq" class="text-zinc-500 transition-colors hover:text-tactical-accent">Garantía de por vida</a></li>
                    <li><a href="{{ route('contact') }}#faq" class="text-zinc-500 transition-colors hover:text-tactical-accent">Leyes y regulaciones</a></li>
                    @auth
                        <li><a href="{{ route('orders.index') }}" class="text-zinc-500 transition-colors hover:text-tactical-accent">Seguimiento de pedidos</a></li>
                    @endauth
                </ul>
            </div>

            <div>
                <h4 class="mb-5 text-xs font-bold uppercase tracking-[0.25em] text-white">Redes seguras</h4>
                <div class="flex gap-3">
                    @foreach (['instagram' => 'https://www.instagram.com', 'youtube' => 'https://www.youtube.com', 'x-twitter' => 'https://x.com'] as $network => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener" class="flex h-10 w-10 items-center justify-center rounded-sm border border-zinc-800 bg-zinc-900 text-zinc-400 transition-all hover:border-tactical-accent hover:bg-tactical-accent hover:text-white" aria-label="{{ $network }}">
                            <i class="fa-brands fa-{{ $network }}"></i>
                        </a>
                    @endforeach
                </div>
                <p class="mt-6 text-xs leading-relaxed text-zinc-600">Venta exclusiva a mayores de 18 años. El comprador se compromete a cumplir la normativa vigente sobre porte de armas blancas.</p>
            </div>
        </div>

        <div class="mt-14 flex flex-col items-center justify-between gap-4 border-t border-zinc-900 pt-8 text-xs text-zinc-600 md:flex-row">
            <p>&copy; {{ date('Y') }} Apex Cutlery. Todos los derechos reservados.</p>
            <div class="flex items-center gap-3 text-xl text-zinc-700">
                <i class="fa-brands fa-cc-visa"></i>
                <i class="fa-brands fa-cc-mastercard"></i>
                <i class="fa-brands fa-cc-paypal"></i>
                <i class="fa-brands fa-cc-apple-pay"></i>
            </div>
        </div>
    </div>
</footer>
