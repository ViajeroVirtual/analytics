@extends('layouts.app')

@section('title', 'Crear cuenta')

@section('content')
    <x-auth-shell heading="Alistamiento" subheading="Crea tu cuenta para comprar y seguir tus pedidos." backdrop="Alpha Recon.png">
        <form action="{{ route('register.post') }}" method="POST" class="space-y-5">
            @csrf
            @include('partials.field', ['name' => 'name', 'label' => 'Nombre', 'placeholder' => 'Tu nombre', 'autocomplete' => 'name', 'attributes' => 'required autofocus'])
            @include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'placeholder' => 'operador@ejemplo.com', 'autocomplete' => 'email', 'attributes' => 'required'])
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                @include('partials.field', ['name' => 'password', 'label' => 'Contraseña', 'type' => 'password', 'placeholder' => 'Mín. 8 caracteres', 'autocomplete' => 'new-password', 'attributes' => 'required'])
                @include('partials.field', ['name' => 'password_confirmation', 'label' => 'Repetir', 'type' => 'password', 'placeholder' => '••••••••', 'autocomplete' => 'new-password', 'attributes' => 'required'])
            </div>

            <div>
                <label class="flex cursor-pointer items-start gap-3">
                    <input type="checkbox" name="terms" value="1" class="form-checkbox mt-0.5" @checked(old('terms'))>
                    <span class="text-sm text-zinc-400">Confirmo que soy mayor de 18 años y acepto las condiciones de venta.</span>
                </label>
                @error('terms')
                    <p class="form-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-full py-4">Crear cuenta <i class="fa-solid fa-user-plus"></i></button>
        </form>

        <p class="mt-8 border-t border-zinc-800 pt-6 text-center text-sm text-zinc-400">
            ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="font-semibold text-tactical-accent hover:underline">Inicia sesión</a>
        </p>
    </x-auth-shell>
@endsection
