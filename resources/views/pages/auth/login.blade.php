@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
    <x-auth-shell heading="Acceso restringido" subheading="Identifícate para acceder a tu arsenal." backdrop="Sombras.png">
        <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
            @csrf
            @include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'placeholder' => 'operador@ejemplo.com', 'autocomplete' => 'email', 'attributes' => 'required autofocus'])
            @include('partials.field', ['name' => 'password', 'label' => 'Contraseña', 'type' => 'password', 'placeholder' => '••••••••', 'autocomplete' => 'current-password', 'attributes' => 'required'])

            <label class="flex cursor-pointer items-center gap-3">
                <input type="checkbox" name="remember" value="1" class="form-checkbox">
                <span class="text-sm text-zinc-400">Mantener sesión iniciada</span>
            </label>

            <button type="submit" class="btn btn-primary w-full py-4">Entrar <i class="fa-solid fa-right-to-bracket"></i></button>
        </form>

        <p class="mt-8 border-t border-zinc-800 pt-6 text-center text-sm text-zinc-400">
            ¿Aún no tienes cuenta? <a href="{{ route('register') }}" class="font-semibold text-tactical-accent hover:underline">Regístrate</a>
        </p>
    </x-auth-shell>
@endsection
