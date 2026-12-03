<?php

namespace App\Http\Controllers;

use App\Enums\AnalyticEvent;
use App\Enums\OrderStatus;
use App\Http\Requests\CheckoutRequest;
use App\Models\Analytic;
use App\Models\CartItem;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $cartItems = $request->user()->cartItems()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.view');
        }

        $subtotal = $cartItems->sum(fn (CartItem $item) => $item->subtotal());
        $shippingCost = Order::shippingCostFor($subtotal);

        foreach ($cartItems as $cartItem) {
            Analytic::record(AnalyticEvent::CheckoutStart, $cartItem->product, meta: ['quantity' => $cartItem->quantity, 'cart_subtotal' => $subtotal]);
        }

        return view('pages.checkout.payment', [
            'user' => $request->user(),
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'shippingCost' => $shippingCost,
            'total' => $subtotal + $shippingCost,
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $user = $request->user();
        $cartItems = $user->cartItems()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.view');
        }

        $outOfStock = $cartItems->first(fn (CartItem $item) => $item->quantity > $item->product->stock);

        if ($outOfStock !== null) {
            Analytic::record(AnalyticEvent::CheckoutFailed, $outOfStock->product, meta: ['reason' => 'stock']);

            return redirect()->route('cart.view')->with('error', 'No queda stock suficiente de '.$outOfStock->product->name.'.');
        }

        $order = DB::transaction(function () use ($request, $user, $cartItems) {
            $subtotal = $cartItems->sum(fn (CartItem $item) => $item->subtotal());
            $shippingCost = Order::shippingCostFor($subtotal);

            $order = $user->orders()->create([
                'reference' => 'APX-'.strtoupper(Str::random(8)),
                'status' => OrderStatus::Pending,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total' => $subtotal + $shippingCost,
                'shipping_name' => $request->validated('shipping_name'),
                'shipping_phone' => $request->validated('shipping_phone'),
                'shipping_address' => $request->validated('shipping_address'),
                'shipping_city' => $request->validated('shipping_city'),
                'shipping_postal_code' => $request->validated('shipping_postal_code'),
                'card_last_four' => substr($request->validated('card_number'), -4),
            ]);

            foreach ($cartItems as $cartItem) {
                $order->items()->create([
                    'product_id' => $cartItem->product_id,
                    'product_name' => $cartItem->product->name,
                    'unit_price' => $cartItem->product->price,
                    'quantity' => $cartItem->quantity,
                    'subtotal' => $cartItem->subtotal(),
                ]);

                $cartItem->product->decrement('stock', $cartItem->quantity);
            }

            $user->cartItems()->delete();

            if ($request->boolean('save_address')) {
                $user->update([
                    'phone' => $request->validated('shipping_phone'),
                    'address' => $request->validated('shipping_address'),
                    'city' => $request->validated('shipping_city'),
                    'postal_code' => $request->validated('shipping_postal_code'),
                ]);
            }

            return $order;
        });

        foreach ($cartItems as $cartItem) {
            Analytic::record(AnalyticEvent::OrderPlaced, $cartItem->product, $order, [
                'quantity' => $cartItem->quantity,
                'subtotal' => $cartItem->subtotal(),
            ]);
        }

        return redirect()->route('orders.show', $order)->with('order_placed', true);
    }
}
