<?php

namespace Database\Seeders;

use App\Enums\AnalyticEvent;
use App\Enums\OrderStatus;
use App\Models\Analytic;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Datos de ejemplo (clientes, pedidos y analíticas de los últimos 30 días)
 * para que el panel de administración muestre gráficas desde el primer momento.
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        $customers = User::factory()->count(12)->create();

        foreach (range(1, 400) as $visit) {
            $visitedAt = Carbon::now()->subDays(random_int(0, 29))->subMinutes(random_int(0, 1439));
            $sessionId = Str::random(40);
            $customer = random_int(1, 100) <= 45 ? $customers->random() : null;
            $product = $products->random();

            $this->track(AnalyticEvent::CatalogView, $visitedAt, $sessionId, $customer);
            $this->track(AnalyticEvent::ProductView, $visitedAt->copy()->addMinute(), $sessionId, $customer, $product);

            if (random_int(1, 100) > 38) {
                continue;
            }

            $this->track(AnalyticEvent::CartAdd, $visitedAt->copy()->addMinutes(2), $sessionId, $customer, $product, ['quantity' => 1]);

            if ($customer === null || random_int(1, 100) > 60) {
                continue;
            }

            $this->track(AnalyticEvent::CheckoutStart, $visitedAt->copy()->addMinutes(4), $sessionId, $customer, $product);

            if (random_int(1, 100) > 70) {
                continue;
            }

            $order = $this->createOrder($customer, $product, $visitedAt->copy()->addMinutes(6));
            $this->track(AnalyticEvent::OrderPlaced, $visitedAt->copy()->addMinutes(6), $sessionId, $customer, $product, ['total' => (float) $order->total], $order);
        }
    }

    /**
     * @param  array<string, mixed>  $meta
     */
    private function track(
        AnalyticEvent $event,
        Carbon $at,
        string $sessionId,
        ?User $user = null,
        ?Product $product = null,
        array $meta = [],
        ?Order $order = null,
    ): void {
        $analytic = new Analytic([
            'key' => $event,
            'user_id' => $user?->id,
            'product_id' => $product?->id,
            'order_id' => $order?->id,
            'session_id' => $sessionId,
            'url' => $product ? url('/producto/'.$product->slug) : url('/catalogo'),
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Demo seeder',
            'meta' => $meta === [] ? null : $meta,
        ]);
        $analytic->created_at = $at;
        $analytic->save();
    }

    private function createOrder(User $customer, Product $product, Carbon $at): Order
    {
        $subtotal = (float) $product->price;
        $shipping = Order::shippingCostFor($subtotal);
        $status = $at->diffInDays(now()) > 7
            ? OrderStatus::Delivered
            : collect([OrderStatus::Pending, OrderStatus::Processing, OrderStatus::Shipped])->random();

        $order = new Order([
            'user_id' => $customer->id,
            'reference' => 'APX-'.strtoupper(Str::random(8)),
            'status' => $status,
            'subtotal' => $subtotal,
            'shipping_cost' => $shipping,
            'total' => $subtotal + $shipping,
            'shipping_name' => $customer->name,
            'shipping_address' => fake()->streetAddress(),
            'shipping_city' => fake()->city(),
            'shipping_postal_code' => fake()->postcode(),
            'card_last_four' => (string) random_int(1000, 9999),
        ]);
        $order->created_at = $at;
        $order->updated_at = $at;
        $order->save();

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit_price' => $product->price,
            'quantity' => 1,
            'subtotal' => $product->price,
        ]);

        return $order;
    }
}
