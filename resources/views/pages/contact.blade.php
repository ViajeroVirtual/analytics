@extends('layouts.app')

@section('title', 'Contacto')

@section('content')
    @include('partials.page-header', [
        'eyebrow' => 'Soporte 24h',
        'title' => 'Comando',
        'highlight' => 'central',
        'subtitle' => '¿Dudas sobre equipamiento? ¿Pedidos especiales para tu unidad? Contacta con nuestros operadores. Responderemos en menos de 24 horas.',
    ])

    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-5">
            {{-- Coordenadas --}}
            <aside class="relative overflow-hidden rounded-sm border border-zinc-800 bg-zinc-950 p-8 lg:col-span-2">
                <i class="fa-solid fa-crosshairs pointer-events-none absolute -bottom-12 -right-12 -rotate-45 text-[15rem] text-zinc-800/30"></i>
                <h2 class="relative mb-8 font-display text-2xl font-black uppercase text-white">Coordenadas</h2>
                <ul class="relative space-y-7">
                    @foreach ([
                        ['icon' => 'fa-map-location-dot', 'title' => 'Ubicación de la armería', 'lines' => ['Zona Industrial Norte, Sector Alpha, Bloque 4', '28001 Madrid, España']],
                        ['icon' => 'fa-phone-volume', 'title' => 'Línea segura', 'lines' => ['+34 900 123 456', 'Lunes a viernes, 09:00 – 18:00']],
                        ['icon' => 'fa-envelope-open-text', 'title' => 'Transmisiones (email)', 'lines' => ['operaciones@apexcutlery.es', 'soporte@apexcutlery.es']],
                    ] as $channel)
                        <li class="flex items-start gap-4">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-sm border border-zinc-700 bg-zinc-900 text-lg text-tactical-accent"><i class="fa-solid {{ $channel['icon'] }}"></i></span>
                            <div>
                                <h3 class="mb-1 text-xs font-bold uppercase tracking-widest text-white">{{ $channel['title'] }}</h3>
                                @foreach ($channel['lines'] as $line)
                                    <p class="text-sm text-zinc-400">{{ $line }}</p>
                                @endforeach
                            </div>
                        </li>
                    @endforeach
                </ul>
            </aside>

            {{-- Formulario --}}
            <section class="panel p-8 lg:col-span-3">
                <h2 class="mb-8 font-display text-2xl font-black uppercase text-white">Enviar transmisión</h2>
                <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                    @csrf
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        @include('partials.field', ['name' => 'name', 'label' => 'Nombre en clave', 'value' => auth()->user()?->name, 'autocomplete' => 'name'])
                        @include('partials.field', ['name' => 'email', 'label' => 'Frecuencia (email)', 'type' => 'email', 'value' => auth()->user()?->email, 'autocomplete' => 'email'])
                    </div>
                    <div>
                        <label for="subject" class="form-label">Asunto de la misión</label>
                        <select id="subject" name="subject" class="form-input cursor-pointer">
                            @foreach (['Consulta sobre producto', 'Problemas con envío', 'Suministro a unidades / mayorista', 'Garantía y reparaciones'] as $subject)
                                <option value="{{ $subject }}" @selected(old('subject') === $subject)>{{ $subject }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="message" class="form-label">Mensaje</label>
                        <textarea id="message" name="message" rows="5" @class(['form-input resize-none', 'form-input-error' => $errors->has('message')]) placeholder="Cuéntanos en qué podemos ayudarte…">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="form-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-full py-4">Transmitir mensaje <i class="fa-solid fa-satellite-dish"></i></button>
                </form>
            </section>
        </div>

        {{-- Preguntas frecuentes --}}
        <section id="faq" class="mt-20 scroll-mt-28">
            <p class="eyebrow mb-3">Antes de escribirnos</p>
            <h2 class="section-title mb-8">Preguntas frecuentes</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                @foreach ([
                    ['Envíos y devoluciones', 'Enviamos en 24/48 horas a península. El envío es gratis a partir de 100€ (5,95€ por debajo). Tienes 30 días para devolver cualquier producto sin usar.'],
                    ['Garantía de por vida', 'Todos nuestros cuchillos tienen garantía de por vida contra defectos de materiales y fabricación. El desgaste por uso y el mal uso no están cubiertos.'],
                    ['Leyes y regulaciones', 'Solo vendemos a mayores de 18 años. Es responsabilidad del comprador conocer y respetar la normativa local sobre tenencia y porte de armas blancas.'],
                    ['¿Cómo sigo mi pedido?', 'Desde «Mis pedidos» en tu cuenta puedes ver en todo momento el estado del envío: pendiente, preparando, enviado o entregado.'],
                ] as [$question, $answer])
                    <details class="panel group p-6 [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex cursor-pointer list-none items-center justify-between font-semibold text-white">
                            {{ $question }}
                            <i class="fa-solid fa-plus text-sm text-tactical-accent transition-transform group-open:rotate-45"></i>
                        </summary>
                        <p class="mt-4 text-sm leading-relaxed text-zinc-400">{{ $answer }}</p>
                    </details>
                @endforeach
            </div>
        </section>
    </div>
@endsection
