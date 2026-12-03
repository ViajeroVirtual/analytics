@extends('layouts.app')

@section('title', 'Catálogo')

@section('content')
    @include('partials.page-header', [
        'eyebrow' => 'Arsenal completo',
        'title' => 'Catálogo',
        'highlight' => 'táctico',
        'subtitle' => 'Filtra por tipo de hoja, acero o presupuesto y encuentra la herramienta para tu misión.',
    ])

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <form id="filterForm" method="GET" action="{{ route('catalog') }}">
            {{-- Barra de búsqueda y orden --}}
            <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-center">
                <div class="relative flex-1">
                    <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-zinc-500"></i>
                    <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Buscar por nombre, acero o categoría…" class="form-input py-3.5 pl-11">
                </div>
                <div class="flex items-center gap-3">
                    <label for="sort" class="text-xs font-bold uppercase tracking-widest text-zinc-500">Ordenar</label>
                    <select id="sort" name="sort" onchange="this.form.submit()" class="form-input w-56 cursor-pointer py-3.5">
                        @foreach ($sortOptions as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['sort'] ?? 'relevance') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex flex-col gap-8 lg:flex-row">
                {{-- Filtros --}}
                <aside class="w-full shrink-0 lg:w-72">
                    <div class="panel space-y-8 p-6 lg:sticky lg:top-28">
                        <div class="flex items-center justify-between">
                            <h2 class="flex items-center gap-2 font-display text-lg font-black uppercase text-white"><i class="fa-solid fa-sliders text-tactical-accent"></i> Filtros</h2>
                            @if ($hasActiveFilters)
                                <a href="{{ route('catalog') }}" class="text-xs font-bold uppercase tracking-widest text-tactical-accent hover:text-red-400">Limpiar</a>
                            @endif
                        </div>

                        <fieldset>
                            <legend class="form-label">Tipo de hoja</legend>
                            <div class="space-y-2.5">
                                @foreach ($categories as $category => $count)
                                    <label class="group flex cursor-pointer items-center justify-between">
                                        <span class="flex items-center gap-3">
                                            <input type="checkbox" name="categories[]" value="{{ $category }}" class="form-checkbox" @checked(in_array($category, $filters['categories'] ?? [], true)) onchange="this.form.submit()">
                                            <span class="text-sm text-zinc-300 group-hover:text-white">{{ $category }}</span>
                                        </span>
                                        <span class="font-mono text-xs text-zinc-600">{{ $count }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>

                        <fieldset>
                            <legend class="form-label">Acero</legend>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($steels as $steel => $count)
                                    <label class="cursor-pointer">
                                        <input type="checkbox" name="steels[]" value="{{ $steel }}" class="peer sr-only" @checked(in_array($steel, $filters['steels'] ?? [], true)) onchange="this.form.submit()">
                                        <span class="inline-block rounded-sm border border-zinc-700 px-3 py-1.5 font-mono text-xs text-zinc-400 transition-colors hover:border-zinc-500 hover:text-white peer-checked:border-tactical-accent peer-checked:bg-tactical-accent/15 peer-checked:text-white">{{ $steel }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>

                        <fieldset>
                            <legend class="form-label">Precio (€)</legend>
                            <div class="flex items-center gap-2">
                                <input type="number" name="min_price" value="{{ $filters['min_price'] ?? '' }}" min="0" placeholder="Mín" class="form-input px-3 py-2">
                                <span class="text-zinc-600">—</span>
                                <input type="number" name="max_price" value="{{ $filters['max_price'] ?? '' }}" min="0" placeholder="Máx" class="form-input px-3 py-2">
                            </div>
                        </fieldset>

                        <label class="flex cursor-pointer items-center gap-3">
                            <input type="checkbox" name="in_stock" value="1" class="form-checkbox" @checked($filters['in_stock'] ?? false) onchange="this.form.submit()">
                            <span class="text-sm text-zinc-300">Solo con stock disponible</span>
                        </label>

                        <button type="submit" class="btn btn-secondary w-full">Aplicar filtros</button>
                    </div>
                </aside>

                {{-- Resultados --}}
                <section class="flex-1">
                    <div class="mb-5 flex flex-wrap items-center gap-2">
                        <p class="mr-2 text-sm text-zinc-500">
                            <span class="font-mono font-bold text-white">{{ $products->total() }}</span> {{ $products->total() === 1 ? 'resultado' : 'resultados' }}
                            @if (filled($filters['q'] ?? null)) para «<span class="text-white">{{ $filters['q'] }}</span>» @endif
                        </p>
                        @foreach (array_merge($filters['categories'] ?? [], $filters['steels'] ?? []) as $chip)
                            <span class="badge border border-zinc-700 bg-zinc-900 text-zinc-300">{{ $chip }}</span>
                        @endforeach
                    </div>

                    @if ($products->isNotEmpty())
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">
                            @foreach ($products as $product)
                                @include('partials.product-card', ['product' => $product])
                            @endforeach
                        </div>

                        {{ $products->links('partials.pagination') }}
                    @else
                        <div class="panel flex flex-col items-center px-6 py-24 text-center">
                            <i class="fa-solid fa-ghost mb-6 text-6xl text-zinc-700"></i>
                            <h3 class="font-display text-2xl font-black uppercase text-white">Sin resultados</h3>
                            <p class="mt-2 max-w-md text-zinc-400">No hay armas en el arsenal que coincidan con tus especificaciones.</p>
                            <a href="{{ route('catalog') }}" class="btn btn-primary mt-8">Mostrar todo</a>
                        </div>
                    @endif
                </section>
            </div>
        </form>
    </div>
@endsection
