@extends('layouts.app')

@section('title', 'Mi Carrito — PokéPrint 3D')

@section('content')
<div class="container py-4">
    <h1 class="h2 fw-bold mb-1">Mi Carrito</h1>
    <p class="text-secondary small mb-4">Envío gratis en pedidos superiores a 60 €.</p>

    @if($cart->items->isEmpty())
        <div class="soft-panel p-5 text-center">
            <div class="display-4 mb-2">🛍️</div>
            <h2 class="h4 fw-bold mb-2">Tu carrito está vacío</h2>
            <p class="text-secondary small mb-4">Añade tus figuras 3D de Pokémon favoritas para empezar.</p>
            <a href="{{ route('products.index') }}" data-track="empty_cart_cta" class="btn btn-poke">Ver catálogo</a>
        </div>
    @else
        @php
            $subtotal = $cart->subtotal;
            $shipping = $subtotal >= 60 ? 0 : 4.90;
            $total = $subtotal + $shipping;
            $freePct = min(100, round(($subtotal / 60) * 100));
        @endphp

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="d-flex flex-column gap-3">
                    @foreach($cart->items as $item)
                        <div class="soft-panel p-3 p-sm-4 d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="rounded-3 border" style="width: 90px; height: 90px; object-fit: cover;">
                            <div class="flex-grow-1">
                                <span class="small text-danger fw-semibold">{{ $item->product->category }}</span>
                                <h3 class="h6 fw-bold mb-1">
                                    <a href="{{ route('products.show', $item->product->slug) }}" class="text-dark text-decoration-none">{{ $item->product->name }}</a>
                                </h3>
                                <div class="small text-secondary">{{ number_format($item->unit_price, 2, ',', '.') }} € / ud.</div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <form method="POST" action="{{ route('cart.update', $item->id) }}" class="d-flex align-items-center gap-2 m-0">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ max(1, $item->product->stock) }}"
                                           class="form-control form-control-sm rounded-pill text-center" style="width: 66px;">
                                    <button type="submit" data-track="cart_qty_update" data-product-id="{{ $item->product_id }}" class="btn btn-light border btn-sm rounded-pill px-3">Actualizar</button>
                                </form>
                                <form method="POST" action="{{ route('cart.remove', $item->id) }}" class="m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" data-track="cart_remove_btn" data-product-id="{{ $item->product_id }}" class="btn btn-outline-danger btn-sm rounded-circle" title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-4">
                <div class="soft-panel p-4">
                    <h2 class="h5 fw-bold mb-3">Resumen</h2>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between small text-secondary mb-1">
                            <span>{{ $shipping === 0 ? '¡Tienes envío GRATIS!' : 'Faltan ' . number_format(60 - $subtotal, 2, ',', '.') . ' € para envío gratis' }}</span>
                            <span>{{ $freePct }}%</span>
                        </div>
                        <div class="progress rounded-pill" style="height: 8px;">
                            <div class="progress-bar bg-danger" style="width: {{ $freePct }}%"></div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between small text-secondary mb-2">
                        <span>Subtotal ({{ $cart->total_items }} uds.)</span>
                        <span>{{ number_format($subtotal, 2, ',', '.') }} €</span>
                    </div>
                    <div class="d-flex justify-content-between small text-secondary mb-3">
                        <span>Envío</span>
                        <span class="{{ $shipping === 0 ? 'text-success fw-semibold' : '' }}">
                            {{ $shipping === 0 ? 'GRATIS' : number_format($shipping, 2, ',', '.') . ' €' }}
                        </span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fs-5 fw-bold mb-4">
                        <span>Total</span>
                        <span>{{ number_format($total, 2, ',', '.') }} €</span>
                    </div>

                    <a href="{{ route('checkout.show') }}" data-track="cart_proceed_checkout" class="btn btn-poke w-100">
                        Finalizar compra <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
