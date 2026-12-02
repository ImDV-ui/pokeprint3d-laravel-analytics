<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\Order;
use App\Services\AnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->with('items.product')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id || $request->user()->is_admin, 403);

        $order->load('items.product');

        AnalyticsService::track(
            Analytic::KEY_ORDER_VIEWED,
            'order',
            [
                'order_id' => $order->id,
                'value' => $order->total,
                'metadata' => [
                    'order_number' => $order->order_number,
                    'shipping_status' => $order->shipping_status,
                ],
            ],
            $request,
        );

        return view('orders.show', compact('order'));
    }

    public function showCheckout(Request $request): View|RedirectResponse
    {
        $cart = $request->user()->getOrCreateActiveCart($request->session()->getId());
        $cart->load('items.product');

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Tu carrito está vacío. Añade alguna figura 3D antes de pagar.');
        }

        $subtotal = $cart->subtotal;
        $shippingCost = $subtotal >= 120 ? 0.00 : 7.90;
        $tax = round($subtotal * 0.21, 2);
        $total = round($subtotal + $shippingCost, 2);

        AnalyticsService::track(
            Analytic::KEY_CHECKOUT_START,
            'funnel',
            [
                'product_id' => $cart->items->first()?->product_id,
                'value' => $total,
                'metadata' => [
                    'cart_id' => $cart->id,
                    'items_count' => $cart->total_items,
                ],
            ],
            $request,
        );

        return view('orders.checkout', [
            'cart' => $cart,
            'user' => $request->user(),
            'subtotal' => $subtotal,
            'shippingCost' => $shippingCost,
            'tax' => $tax,
            'total' => $total,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = $request->user()->getOrCreateActiveCart($request->session()->getId());
        $cart->load('items.product');

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Tu carrito está vacío.');
        }

        $validated = $request->validate([
            'shipping_name' => ['required', 'string', 'max:255'],
            'shipping_email' => ['required', 'email', 'max:255'],
            'shipping_phone' => ['nullable', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:100'],
            'shipping_postal_code' => ['required', 'string', 'max:20'],
            'payment_method' => ['required', 'in:card,paypal,bizum'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $order = DB::transaction(function () use ($cart, $validated, $request) {
            $subtotal = 0;

            foreach ($cart->items as $item) {
                if (! $item->product || $item->product->stock < $item->quantity) {
                    throw new \DomainException("Stock insuficiente para la figura {$item->product?->name}.");
                }
                $subtotal += $item->quantity * $item->product->price;
            }

            $shippingCost = $subtotal >= 120 ? 0.00 : 7.90;
            $tax = round($subtotal * 0.21, 2);
            $total = round($subtotal + $shippingCost, 2);

            $nextNumber = (Order::max('id') ?? 0) + 1001;

            $order = Order::create([
                'order_number' => 'PF-2026-'.$nextNumber,
                'user_id' => $request->user()->id,
                'status' => 'printing',
                'shipping_status' => 'preparing',
                'tracking_code' => 'ES3D'.random_int(10000000, 99999999),
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'tax' => $tax,
                'total' => $total,
                'shipping_name' => $validated['shipping_name'],
                'shipping_email' => $validated['shipping_email'],
                'shipping_phone' => $validated['shipping_phone'] ?? null,
                'shipping_address' => $validated['shipping_address'],
                'shipping_city' => $validated['shipping_city'],
                'shipping_postal_code' => $validated['shipping_postal_code'],
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($cart->items as $item) {
                $lineSubtotal = $item->quantity * $item->product->price;

                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'product_sku' => $item->product->sku,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->product->price,
                    'subtotal' => $lineSubtotal,
                ]);

                $item->product->decrement('stock', $item->quantity);

                AnalyticsService::track(
                    Analytic::KEY_PRODUCT_PURCHASED,
                    'funnel',
                    [
                        'product_id' => $item->product_id,
                        'order_id' => $order->id,
                        'value' => $lineSubtotal,
                        'metadata' => [
                            'quantity' => $item->quantity,
                            'order_number' => $order->order_number,
                            'sku' => $item->product->sku,
                        ],
                    ],
                    $request,
                );
            }

            $cart->update([
                'status' => 'converted',
                'last_activity_at' => now(),
            ]);

            AnalyticsService::track(
                Analytic::KEY_ORDER_COMPLETED,
                'revenue',
                [
                    'order_id' => $order->id,
                    'value' => $total,
                    'metadata' => [
                        'order_number' => $order->order_number,
                        'items_count' => $cart->total_items,
                        'payment_method' => $order->payment_method,
                    ],
                ],
                $request,
            );

            return $order;
        });

        return redirect()->route('orders.show', $order)
            ->with('success', "¡Pedido {$order->order_number} confirmado! Tu figura 3D ya está en cola de impresión.");
    }
}
