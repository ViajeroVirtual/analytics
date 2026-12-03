<?php

use App\Enums\AnalyticEvent;
use App\Models\Analytic;
use App\Models\Order;
use App\Models\User;

test('a visitor can register and is logged in', function () {
    $this->post(route('register.post'), [
        'name' => 'Nuevo Operador',
        'email' => 'nuevo@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'terms' => '1',
    ])->assertRedirect(route('catalog'));

    $this->assertAuthenticated();
    expect(User::where('email', 'nuevo@example.com')->sole()->is_admin)->toBeFalse()
        ->and(Analytic::where('key', AnalyticEvent::UserRegister)->exists())->toBeTrue();
});

test('registration requires accepting the terms and a unique email', function () {
    User::factory()->create(['email' => 'repetido@example.com']);

    $this->post(route('register.post'), [
        'name' => 'X',
        'email' => 'repetido@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertSessionHasErrors(['email', 'terms']);

    $this->assertGuest();
});

test('users can log in and failed attempts are tracked', function () {
    $user = User::factory()->create();

    $this->post(route('login.post'), ['email' => $user->email, 'password' => 'incorrecta'])->assertSessionHasErrors('email');
    $this->assertGuest();

    $this->post(route('login.post'), ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('home'));
    $this->assertAuthenticatedAs($user);

    expect(Analytic::where('key', AnalyticEvent::UserLoginFailed)->count())->toBe(1)
        ->and(Analytic::where('key', AnalyticEvent::UserLogin)->count())->toBe(1);
});

test('users can update their profile', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->put(route('profile.update'), [
        'name' => 'Nombre Nuevo',
        'email' => $user->email,
        'city' => 'Valencia',
        'postal_code' => '46001',
    ])->assertSessionHasNoErrors();

    expect($user->fresh())->name->toBe('Nombre Nuevo')->city->toBe('Valencia');
});

test('users cannot make themselves admin through the profile form', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->put(route('profile.update'), [
        'name' => $user->name,
        'email' => $user->email,
        'is_admin' => true,
    ]);

    expect($user->fresh()->is_admin)->toBeFalse();
});

test('users can change their password', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->put(route('profile.password'), [
        'current_password' => 'password',
        'password' => 'nueva-clave-segura',
        'password_confirmation' => 'nueva-clave-segura',
    ])->assertSessionHasNoErrors();

    $this->post(route('logout'));
    $this->post(route('login.post'), ['email' => $user->email, 'password' => 'nueva-clave-segura']);
    $this->assertAuthenticatedAs($user);
});

test('users can delete their account and keep orders anonymised', function () {
    $user = User::factory()->create();
    $order = Order::create([
        'user_id' => $user->id,
        'reference' => 'APX-TEST0002',
        'subtotal' => 10, 'total' => 10,
        'shipping_name' => 'X', 'shipping_address' => 'Y', 'shipping_city' => 'Z', 'shipping_postal_code' => '12001',
        'card_last_four' => '4242',
    ]);

    $this->actingAs($user)->delete(route('profile.destroy'), ['delete_password' => 'incorrecta'])
        ->assertSessionHasErrorsIn('deletion', 'delete_password');
    expect($user->fresh())->not->toBeNull();

    $this->actingAs($user)->delete(route('profile.destroy'), ['delete_password' => 'password'])
        ->assertRedirect(route('home'));

    $this->assertGuest();
    expect(User::find($user->id))->toBeNull()
        ->and($order->fresh()->user_id)->toBeNull();
});
