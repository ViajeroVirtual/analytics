<?php

use App\Enums\AnalyticEvent;
use App\Enums\OrderStatus;
use App\Models\Analytic;
use App\Models\CartItem;
use App\Models\ExceptionLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

/**
 * @return array<string, string>
 */
function validCheckoutData(): array
{
    return [
        'shipping_name' => 'Ana Pérez',
        'shipping_phone' => '600123456',
        'shipping_address' => 'Calle Mayor 1',
        'shipping_city' => 'Castellón',
        'shipping_postal_code' => '12001',
        'card_holder' => 'Ana Pérez',
        'card_number' => '4242 4242 4242 4242',
        'card_expiry' => '12/30',
        'card_cvc' => '123',
    ];
}

test('the catalog searches and filters products', function () {
    Product::factory()->create(['name' => 'Karambit Sombras', 'category' => 'Defensa Personal', 'steel' => 'N690Co', 'price' => 99]);
    Product::factory()->create(['name' => 'Bushcraft Pro', 'category' => 'Hoja Fija', 'steel' => '1095', 'price' => 89]);
    Product::factory()->inactive()->create(['name' => 'Karambit Oculto']);

    $this->get(route('catalog', ['q' => 'karambit']))
        ->assertOk()
        ->assertSee('Karambit Sombras')
        ->assertDontSee('Bushcraft Pro')
        ->assertDontSee('Karambit Oculto');

    $this->get(route('catalog', ['categories' => ['Hoja Fija'], 'max_price' => 95]))
        ->assertOk()
        ->assertSee('Bushcraft Pro')
        ->assertDontSee('Karambit Sombras');

    expect(Analytic::where('key', AnalyticEvent::CatalogSearch)->first()->meta)->toMatchArray(['term' => 'karambit', 'results' => 1])
        ->and(Analytic::where('key', AnalyticEvent::CatalogFilter)->exists())->toBeTrue();
});

test('viewing a product records the analytic event', function () {
    $product = Product::factory()->create();

    $this->get(route('product', $product))->assertOk()->assertSee($product->name);

    expect(Analytic::where('key', AnalyticEvent::ProductView)->where('product_id', $product->id)->count())->toBe(1);
});

test('guests must log in before using the cart', function () {
    $product = Product::factory()->create();

    $this->post(route('cart.add', $product))->assertRedirect(route('login'));
    $this->get(route('cart.view'))->assertRedirect(route('login'));
});

test('the cart belongs to the user and respects stock', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock' => 3]);

    $this->actingAs($user)->post(route('cart.add', $product), ['quantity' => 2])->assertRedirect(route('cart.view'));
    $this->actingAs($user)->post(route('cart.add', $product), ['quantity' => 5]);

    $cartItem = $user->cartItems()->first();
    expect($cartItem->quantity)->toBe(3);

    $this->actingAs($user)->patch(route('cart.update', $cartItem), ['quantity' => 1]);
    expect($cartItem->fresh()->quantity)->toBe(1);

    $intruder = User::factory()->create();
    $this->actingAs($intruder)->delete(route('cart.remove', $cartItem))->assertForbidden();

    $this->actingAs($user)->delete(route('cart.remove', $cartItem));
    expect(CartItem::count())->toBe(0)
        ->and(Analytic::where('key', AnalyticEvent::CartAdd)->count())->toBe(2)
        ->and(Analytic::where('key', AnalyticEvent::CartRemove)->count())->toBe(1);
});

test('checking out creates an order, empties the cart and tracks the funnel', function () {
    $user = User::factory()->create();
    $knife = Product::factory()->create(['price' => 60, 'stock' => 10]);
    $machete = Product::factory()->create(['price' => 30, 'stock' => 10]);
    $user->cartItems()->create(['product_id' => $knife->id, 'quantity' => 1]);
    $user->cartItems()->create(['product_id' => $machete->id, 'quantity' => 2]);

    $this->actingAs($user)->get(route('checkout.show'))->assertOk()->assertSee('Confirmar pedido');

    $response = $this->actingAs($user)->post(route('checkout.store'), validCheckoutData() + ['save_address' => '1']);

    $order = Order::sole();
    $response->assertRedirect(route('orders.show', $order));

    expect($order->status)->toBe(OrderStatus::Pending)
        ->and((float) $order->subtotal)->toBe(120.0)
        ->and((float) $order->shipping_cost)->toBe(0.0)
        ->and($order->card_last_four)->toBe('4242')
        ->and($order->items)->toHaveCount(2)
        ->and($user->cartItems()->count())->toBe(0)
        ->and($knife->fresh()->stock)->toBe(9)
        ->and($machete->fresh()->stock)->toBe(8)
        ->and($user->fresh()->city)->toBe('Castellón')
        ->and(Analytic::where('key', AnalyticEvent::CheckoutStart)->count())->toBe(2)
        ->and(Analytic::where('key', AnalyticEvent::OrderPlaced)->where('order_id', $order->id)->count())->toBe(2);

    $this->actingAs($user)->get(route('orders.show', $order))->assertOk()->assertSee($order->reference);
});

test('orders below the free shipping threshold pay shipping', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['price' => 40, 'stock' => 5]);
    $user->cartItems()->create(['product_id' => $product->id, 'quantity' => 1]);

    $this->actingAs($user)->post(route('checkout.store'), validCheckoutData());

    expect((float) Order::sole()->total)->toBe(40 + Order::SHIPPING_COST);
});

test('checkout validates the payment details', function () {
    $user = User::factory()->create();
    $user->cartItems()->create(['product_id' => Product::factory()->create()->id, 'quantity' => 1]);

    $this->actingAs($user)
        ->post(route('checkout.store'), ['card_number' => '12', 'shipping_postal_code' => 'abc'] + validCheckoutData())
        ->assertSessionHasErrors(['card_number', 'shipping_postal_code']);

    expect(Order::count())->toBe(0);
});

test('users cannot see orders from other users', function () {
    $order = Order::create([
        'user_id' => User::factory()->create()->id,
        'reference' => 'APX-TEST0001',
        'subtotal' => 10, 'total' => 10,
        'shipping_name' => 'X', 'shipping_address' => 'Y', 'shipping_city' => 'Z', 'shipping_postal_code' => '12001',
        'card_last_four' => '4242',
    ]);

    $this->actingAs(User::factory()->create())->get(route('orders.show', $order))->assertNotFound();
});

test('not found errors are stored in the exception log', function () {
    $this->get('/producto/no-existe')->assertNotFound();

    $exceptionLog = ExceptionLog::sole();

    expect($exceptionLog->status_code)->toBe(404)
        ->and($exceptionLog->url)->toContain('/producto/no-existe');
});
