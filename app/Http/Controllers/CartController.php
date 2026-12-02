<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\AnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = $request->user()->getOrCreateActiveCart($request->session()->getId());
        $cart->load('items.product');

        AnalyticsService::track(
            Analytic::KEY_CART_VIEW,
            'funnel',
            [
                'value' => $cart->subtotal,
                'metadata' => [
                    'cart_id' => $cart->id,
                    'items_count' => $cart->total_items,
                ],
            ],
            $request,
        );

        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
            'buy_now' => ['nullable', 'boolean'],
        ]);

        $qty = (int) ($validated['quantity'] ?? 1);

        if ($product->stock < 1) {
            return back()->with('error', 'Esta figura está agotada temporalmente.');
        }

        $cart = $request->user()->getOrCreateActiveCart($request->session()->getId());
        $existing = $cart->items()->where('product_id', $product->id)->first();

        $newQty = min($product->stock, ($existing?->quantity ?? 0) + $qty);

        if ($existing) {
            $existing->update([
                'quantity' => $newQty,
                'unit_price' => $product->price,
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $newQty,
                'unit_price' => $product->price,
            ]);
        }

        $cart->update(['last_activity_at' => now()]);

        AnalyticsService::track(
            Analytic::KEY_CART_ADD,
            'funnel',
            [
                'product_id' => $product->id,
                'value' => $product->price * $qty,
                'metadata' => [
                    'cart_id' => $cart->id,
                    'quantity_added' => $qty,
                    'new_quantity' => $newQty,
                    'sku' => $product->sku,
                    'buy_now' => (bool) ($validated['buy_now'] ?? false),
                ],
            ],
            $request,
        );

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout.show');
        }

        return back()->with('success', "«{$product->name}» añadida al carrito.");
    }

    public function updateItem(Request $request, CartItem $item): RedirectResponse
    {
        abort_unless($item->cart->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $maxStock = max(1, (int) ($item->product?->stock ?? 1));
        $newQty = min($maxStock, (int) $validated['quantity']);
        $oldQty = $item->quantity;

        $item->update(['quantity' => $newQty]);
        $item->cart->update(['last_activity_at' => now()]);

        AnalyticsService::track(
            Analytic::KEY_CART_UPDATE_QTY,
            'funnel',
            [
                'product_id' => $item->product_id,
                'value' => $item->unit_price * $newQty,
                'metadata' => [
                    'old_qty' => $oldQty,
                    'new_qty' => $newQty,
                ],
            ],
            $request,
        );

        return back()->with('success', 'Cantidad actualizada en el carrito.');
    }

    public function removeItem(Request $request, CartItem $item): RedirectResponse
    {
        abort_unless($item->cart->user_id === $request->user()->id, 403);

        $productId = $item->product_id;
        $lostValue = $item->subtotal;

        $item->delete();
        $item->cart->update(['last_activity_at' => now()]);

        AnalyticsService::track(
            Analytic::KEY_CART_REMOVE,
            'funnel',
            [
                'product_id' => $productId,
                'value' => $lostValue,
                'metadata' => ['reason' => 'user_removed'],
            ],
            $request,
        );

        return back()->with('success', 'Producto eliminado del carrito.');
    }
}
