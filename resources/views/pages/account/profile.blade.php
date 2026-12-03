@extends('layouts.app')

@section('title', 'Mi cuenta')

@section('content')
    @include('partials.page-header', ['eyebrow' => 'Mi cuenta', 'title' => 'Ficha del', 'highlight' => 'operador', 'subtitle' => 'Miembro desde '.$user->created_at->translatedFormat('F \d\e Y').' · '.$ordersCount.' '.($ordersCount === 1 ? 'pedido' : 'pedidos')])

    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 py-10 sm:px-6 lg:grid-cols-4 lg:px-8">
        @include('partials.account-nav')

        <div class="space-y-8 lg:col-span-3">
            {{-- Datos personales --}}
            <section class="panel p-6 sm:p-8">
                <h2 class="font-display text-lg font-black uppercase text-white">Datos personales</h2>
                <p class="mb-6 mt-1 text-sm text-zinc-500">Se usarán para rellenar automáticamente tus envíos.</p>
                <form action="{{ route('profile.update') }}" method="POST" class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    @csrf
                    @method('PUT')
                    @include('partials.field', ['name' => 'name', 'label' => 'Nombre', 'value' => $user->name, 'autocomplete' => 'name'])
                    @include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $user->email, 'autocomplete' => 'email'])
                    @include('partials.field', ['name' => 'phone', 'label' => 'Teléfono', 'type' => 'tel', 'value' => $user->phone, 'autocomplete' => 'tel'])
                    @include('partials.field', ['name' => 'city', 'label' => 'Ciudad', 'value' => $user->city, 'autocomplete' => 'address-level2'])
                    @include('partials.field', ['name' => 'address', 'label' => 'Dirección', 'value' => $user->address, 'autocomplete' => 'street-address'])
                    @include('partials.field', ['name' => 'postal_code', 'label' => 'Código postal', 'value' => $user->postal_code, 'autocomplete' => 'postal-code'])
                    <div class="sm:col-span-2">
                        <button type="submit" class="btn btn-primary">Guardar cambios <i class="fa-solid fa-floppy-disk"></i></button>
                    </div>
                </form>
            </section>

            {{-- Contraseña --}}
            <section class="panel p-6 sm:p-8">
                <h2 class="font-display text-lg font-black uppercase text-white">Cambiar contraseña</h2>
                <p class="mb-6 mt-1 text-sm text-zinc-500">Usa al menos 8 caracteres.</p>
                <form action="{{ route('profile.password') }}" method="POST" class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                    @csrf
                    @method('PUT')
                    @include('partials.field', ['name' => 'current_password', 'label' => 'Contraseña actual', 'type' => 'password', 'autocomplete' => 'current-password', 'bag' => 'password'])
                    @include('partials.field', ['name' => 'password', 'label' => 'Nueva contraseña', 'type' => 'password', 'autocomplete' => 'new-password', 'bag' => 'password'])
                    @include('partials.field', ['name' => 'password_confirmation', 'label' => 'Repetir contraseña', 'type' => 'password', 'autocomplete' => 'new-password', 'bag' => 'password'])
                    <div class="sm:col-span-3">
                        <button type="submit" class="btn btn-secondary">Actualizar contraseña <i class="fa-solid fa-key"></i></button>
                    </div>
                </form>
            </section>

            {{-- Borrar cuenta --}}
            <section class="rounded-sm border border-red-900/60 bg-red-950/20 p-6 sm:p-8">
                <h2 class="flex items-center gap-3 font-display text-lg font-black uppercase text-red-400"><i class="fa-solid fa-triangle-exclamation"></i> Zona peligrosa</h2>
                <p class="mb-6 mt-1 max-w-2xl text-sm text-zinc-400">Al borrar tu cuenta se eliminarán tus datos y tu carrito. Los pedidos ya realizados se conservan de forma anónima por motivos de facturación. Esta acción no se puede deshacer.</p>
                <form action="{{ route('profile.destroy') }}" method="POST" class="flex flex-col gap-4 sm:flex-row sm:items-end" data-confirm="¿Seguro que quieres borrar tu cuenta? Esta acción no se puede deshacer.">
                    @csrf
                    @method('DELETE')
                    @include('partials.field', ['name' => 'delete_password', 'label' => 'Confirma con tu contraseña', 'type' => 'password', 'autocomplete' => 'current-password', 'bag' => 'deletion', 'class' => 'flex-1 sm:max-w-sm'])
                    <button type="submit" class="btn btn-danger">Borrar mi cuenta <i class="fa-solid fa-user-xmark"></i></button>
                </form>
            </section>
        </div>
    </div>
@endsection
