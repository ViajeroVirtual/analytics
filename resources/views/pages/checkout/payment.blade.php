@extends('layouts.app')

@section('title', 'Pago')

@section('content')
    @include('partials.checkout-steps', ['currentStep' => 2])

    <div class="mx-auto max-w-7xl px-4 pb-10 sm:px-6 lg:px-8">
        <h1 class="mb-10 font-display text-4xl font-black uppercase tracking-tight text-white">Envío <span class="text-tactical-accent">y pago</span></h1>

        <div class="grid grid-cols-1 gap-10 lg:grid-cols-3">
            <form id="checkout-form" action="{{ route('checkout.store') }}" method="POST" class="space-y-8 lg:col-span-2" novalidate>
                @csrf

                <section class="panel p-6 sm:p-8">
                    <h2 class="mb-6 flex items-center gap-3 font-display text-lg font-black uppercase text-white">
                        <span class="flex h-8 w-8 items-center justify-center rounded-sm bg-tactical-accent/15 text-sm text-tactical-accent"><i class="fa-solid fa-location-dot"></i></span>
                        Coordenadas de entrega
                    </h2>
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        @include('partials.field', ['name' => 'shipping_name', 'label' => 'Nombre completo', 'value' => $user->name, 'autocomplete' => 'name'])
                        @include('partials.field', ['name' => 'shipping_phone', 'label' => 'Teléfono', 'type' => 'tel', 'value' => $user->phone, 'placeholder' => '600 000 000', 'autocomplete' => 'tel'])
                        @include('partials.field', ['name' => 'shipping_address', 'label' => 'Dirección', 'value' => $user->address, 'placeholder' => 'Calle, número, piso', 'autocomplete' => 'street-address', 'class' => 'sm:col-span-2'])
                        @include('partials.field', ['name' => 'shipping_city', 'label' => 'Ciudad', 'value' => $user->city, 'autocomplete' => 'address-level2'])
                        @include('partials.field', ['name' => 'shipping_postal_code', 'label' => 'Código postal', 'value' => $user->postal_code, 'placeholder' => '12001', 'autocomplete' => 'postal-code', 'attributes' => 'inputmode="numeric" maxlength="5"'])
                    </div>
                    <label class="mt-5 flex cursor-pointer items-center gap-3">
                        <input type="checkbox" name="save_address" value="1" class="form-checkbox" @checked(old('save_address', blank($user->address)))>
                        <span class="text-sm text-zinc-400">Guardar esta dirección en mi cuenta</span>
                    </label>
                </section>

                <section class="panel p-6 sm:p-8">
                    <h2 class="mb-2 flex items-center gap-3 font-display text-lg font-black uppercase text-white">
                        <span class="flex h-8 w-8 items-center justify-center rounded-sm bg-tactical-accent/15 text-sm text-tactical-accent"><i class="fa-solid fa-credit-card"></i></span>
                        Método de pago
                    </h2>
                    <p class="mb-6 text-xs text-zinc-500"><i class="fa-solid fa-circle-info mr-1"></i> Tienda de demostración: no se realiza ningún cargo y solo se guardan los 4 últimos dígitos.</p>
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-4">
                        @include('partials.field', ['name' => 'card_holder', 'label' => 'Titular', 'value' => $user->name, 'autocomplete' => 'cc-name', 'class' => 'sm:col-span-4'])
                        @include('partials.field', ['name' => 'card_number', 'label' => 'Número de tarjeta', 'placeholder' => '4242 4242 4242 4242', 'autocomplete' => 'cc-number', 'attributes' => 'inputmode="numeric" data-card-number', 'class' => 'sm:col-span-2'])
                        @include('partials.field', ['name' => 'card_expiry', 'label' => 'Caducidad', 'placeholder' => 'MM/AA', 'autocomplete' => 'cc-exp', 'attributes' => 'inputmode="numeric" maxlength="5" data-card-expiry'])
                        @include('partials.field', ['name' => 'card_cvc', 'label' => 'CVC', 'placeholder' => '123', 'autocomplete' => 'cc-csc', 'attributes' => 'inputmode="numeric" maxlength="4"'])
                    </div>
                </section>

                <div class="flex items-center justify-between">
                    <a href="{{ route('cart.view') }}" class="btn btn-ghost px-0"><i class="fa-solid fa-arrow-left"></i> Volver al carrito</a>
                    <button type="submit" class="btn btn-primary px-8 py-4 lg:hidden">Confirmar pedido <i class="fa-solid fa-lock"></i></button>
                </div>
            </form>

            @include('partials.order-summary', [
                'cartItems' => $cartItems,
                'subtotal' => $subtotal,
                'shippingCost' => $shippingCost,
                'total' => $total,
                'submitLabel' => 'Confirmar pedido',
            ])
        </div>
    </div>
@endsection
