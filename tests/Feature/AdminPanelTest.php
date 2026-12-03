<?php

use App\Models\User;

test('only admins can open the admin panel', function () {
    $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();

    $this->actingAs(User::factory()->admin()->create())->get('/admin')->assertOk();
});

test('admins can open every resource', function (string $path) {
    $this->seed();

    $this->actingAs(User::where('is_admin', true)->first())->get($path)->assertOk();
})->with([
    '/admin/analytics',
    '/admin/orders',
    '/admin/products',
    '/admin/users',
    '/admin/exception-logs',
]);
