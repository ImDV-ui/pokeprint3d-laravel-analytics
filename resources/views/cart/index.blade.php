@extends('layouts.app')

@section('title', 'Mi Carrito — PolyForge 3D')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-3xl font-black text-white mb-2">Carrito de compra</h1>
    <p class="text-sm text-slate-400 mb-8">Envío gratuito en pedidos superiores a 120 €.</p>

    @if($cart->items->isEmpty())
        <div class="rounded-2xl border border-slate-800 bg-forge-900 p-12 text-center">
            <div class="text-4xl mb-3">🛒</div>
            <h2 class="text-xl font-bold text-white mb-2">Tu carrito está vacío</h2>
            <p class="text-sm text-slate-400 mb-6">Descubre nuestras figuras coleccionables en resina 8K.</p>
            <a href="{{ route('products.index') }}" data-track="empty_cart_cta" class="inline-block px-6 py-3 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold text-sm">
                Ir al catálogo 3D
            </a>
        </div>
    @else
        @php
            $subtotal = $cart->subtotal;
            $shipping = $subtotal >= 120 ? 0 : 7.90;
            $total = $subtotal + $shipping;
            $freePct = min(100, round(($subtotal / 120) * 100));
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 space-y-4">
                @foreach($cart->items as $item)
                    <div class="rounded-2xl border border-slate-800 bg-forge-900 p-4 sm:p-5 flex flex-col sm:flex-row items-start sm:items-center gap-4">
                        <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-24 h-24 rounded-xl object-cover bg-forge-950 border border-slate-800">
                        <div class="flex-1 min-w-0">
                            <div class="text-xs text-cyan-400 font-semibold">{{ $item->product->category }}</div>
                            <a href="{{ route('products.show', $item->product->slug) }}" class="font-bold text-white hover:text-cyan-300 transition block truncate">
                                {{ $item->product->name }}
                            </a>
                            <div class="text-xs text-slate-400 mt-0.5">{{ $item->product->scale }} · {{ $item->product->material }}</div>
                            <div class="text-sm font-bold text-slate-200 mt-1">{{ number_format($item->unit_price, 2, ',', '.') }} € / ud.</div>
                        </div>

                        <div class="flex items-center gap-3">
                            <form method="POST" action="{{ route('cart.update', $item->id) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ max(1, $item->product->stock) }}"
                                       class="w-16 rounded-lg bg-forge-950 border border-slate-700 px-2 py-1.5 text-sm text-center text-white">
                                <button type="submit" data-track="cart_qty_update" data-product-id="{{ $item->product_id }}" class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-200">
                                    Actualizar
                                </button>
                            </form>

                            <form method="POST" action="{{ route('cart.remove', $item->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" data-track="cart_remove_btn" data-product-id="{{ $item->product_id }}" class="p-2 rounded-lg text-rose-400 hover:bg-rose-500/15 transition" title="Eliminar">
                                    ✕
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <aside class="lg:col-span-4">
                <div class="rounded-2xl border border-slate-800 bg-forge-900 p-6 sticky top-20 space-y-5">
                    <h2 class="text-lg font-bold text-white">Resumen del pedido</h2>

                    <div class="space-y-1.5">
                        <div class="flex justify-between text-xs text-slate-400">
                            <span>{{ $shipping === 0 ? '¡Tienes envío GRATIS!' : 'Te faltan ' . number_format(120 - $subtotal, 2, ',', '.') . ' € para envío gratis' }}</span>
                            <span>{{ $freePct }}%</span>
                        </div>
                        <div class="h-2 rounded-full bg-forge-950 overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-cyan-400 to-indigo-500 rounded-full" style="width: {{ $freePct }}%"></div>
                        </div>
                    </div>

                    <div class="space-y-2 text-sm border-t border-slate-800 pt-4">
                        <div class="flex justify-between text-slate-300">
                            <span>Subtotal ({{ $cart->total_items }} uds.)</span>
                            <span>{{ number_format($subtotal, 2, ',', '.') }} €</span>
                        </div>
                        <div class="flex justify-between text-slate-300">
                            <span>Envío protegido</span>
                            <span class="{{ $shipping === 0 ? 'text-emerald-400 font-semibold' : '' }}">
                                {{ $shipping === 0 ? 'GRATIS' : number_format($shipping, 2, ',', '.') . ' €' }}
                            </span>
                        </div>
                        <div class="flex justify-between text-lg font-black text-white pt-3 border-t border-slate-800">
                            <span>Total (IVA incl.)</span>
                            <span>{{ number_format($total, 2, ',', '.') }} €</span>
                        </div>
                    </div>

                    <a href="{{ route('checkout.show') }}" data-track="cart_proceed_checkout" class="block w-full text-center py-3.5 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold text-sm transition shadow-lg shadow-cyan-500/20">
                        Tramitar pedido →
                    </a>
                </div>
            </aside>
        </div>
    @endif
</div>
@endsection
