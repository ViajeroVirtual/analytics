<?php

namespace App\Http\Controllers;

use App\Enums\AnalyticEvent;
use App\Models\Analytic;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cartItems = $request->user()->cartItems()->with('product')->latest()->get();
        $subtotal = $cartItems->sum(fn (CartItem $item) => $item->subtotal());
        $shippingCost = $cartItems->isEmpty() ? 0 : Order::shippingCostFor($subtotal);

        Analytic::record(AnalyticEvent::CartView, meta: ['items' => $cartItems->sum('quantity'), 'subtotal' => $subtotal]);

        return view('pages.checkout.cart', [
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'shippingCost' => $shippingCost,
            'total' => $subtotal + $shippingCost,
            'amountForFreeShipping' => max(0, Order::FREE_SHIPPING_THRESHOLD - $subtotal),
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);
        $quantity = $validated['quantity'] ?? 1;

        $cartItem = $request->user()->cartItems()->firstOrNew(['product_id' => $product->id]);
        $newQuantity = min(($cartItem->quantity ?? 0) + $quantity, $product->stock);

        if ($newQuantity < 1) {
            return back()->with('error', 'Lo sentimos, '.$product->name.' está agotado.');
        }

        $cartItem->quantity = $newQuantity;
        $cartItem->save();

        Analytic::record(AnalyticEvent::CartAdd, $product, meta: ['quantity' => $quantity]);

        return redirect()->route('cart.view')->with('success', $product->name.' añadido al carrito.');
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $cartItem->update(['quantity' => min($validated['quantity'], $cartItem->product->stock)]);

        Analytic::record(AnalyticEvent::CartUpdate, $cartItem->product, meta: ['quantity' => $cartItem->quantity]);

        return back();
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        Analytic::record(AnalyticEvent::CartRemove, $cartItem->product, meta: ['quantity' => $cartItem->quantity]);

        $cartItem->delete();

        return back()->with('success', 'Producto eliminado del carrito.');
    }
}
