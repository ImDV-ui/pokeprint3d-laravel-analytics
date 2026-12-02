@extends('layouts.app')

@section('title', 'Finalizar compra — PokéPrint 3D')

@section('content')
<div class="container py-4">
    <h1 class="h2 fw-bold mb-1">Finalizar compra</h1>
    <p class="text-secondary small mb-4">Solo necesitamos tu dirección de envío y forma de pago.</p>

    @if($errors->any())
        <div class="alert alert-danger rounded-4 small">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('checkout.store') }}" class="row g-4">
        @csrf
        <div class="col-lg-7">
            <div class="soft-panel p-4 mb-4">
                <h2 class="h5 fw-bold mb-3">1. ¿Dónde enviamos tus figuras?</h2>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Nombre *</label>
                        <input type="text" name="shipping_name" value="{{ old('shipping_name', $user->name) }}" required
                               onfocus="window.PolyForgeTrack && window.PolyForgeTrack('checkout_step_shipping', {metadata:{field:'shipping_name'}})"
                               class="form-control rounded-pill px-3">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Email *</label>
                        <input type="email" name="shipping_email" value="{{ old('shipping_email', $user->email) }}" required class="form-control rounded-pill px-3">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Teléfono</label>
                        <input type="text" name="shipping_phone" value="{{ old('shipping_phone', $user->phone) }}" class="form-control rounded-pill px-3">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Dirección *</label>
                        <input type="text" name="shipping_address" value="{{ old('shipping_address', $user->address) }}" required class="form-control rounded-pill px-3">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Ciudad *</label>
                        <input type="text" name="shipping_city" value="{{ old('shipping_city', $user->city) }}" required class="form-control rounded-pill px-3">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Código Postal *</label>
                        <input type="text" name="shipping_postal_code" value="{{ old('shipping_postal_code', $user->postal_code) }}" required class="form-control rounded-pill px-3">
                    </div>
                </div>
            </div>

            <div class="soft-panel p-4">
                <h2 class="h5 fw-bold mb-3">2. Forma de pago</h2>
                <div class="row g-2 mb-3">
                    @foreach(['card' => '💳 Tarjeta', 'paypal' => '🅿️ PayPal', 'bizum' => '📱 Bizum'] as $val => $label)
                        <div class="col-sm-4">
                            <label class="d-flex align-items-center gap-2 p-3 border rounded-4 cursor-pointer bg-light">
                                <input type="radio" name="payment_method" value="{{ $val }}" @checked(old('payment_method', 'card') === $val)
                                       onchange="window.PolyForgeTrack && window.PolyForgeTrack('checkout_step_payment', {metadata:{method:'{{ $val }}'}})"
                                       class="form-check-input m-0">
                                <span class="fw-semibold small">{{ $label }}</span>
                            </label>
                        </div>
                    @endforeach
                </div>
                <div>
                    <label class="form-label small fw-semibold">Notas (opcional)</label>
                    <textarea name="notes" rows="2" class="form-control rounded-4" placeholder="Ej: Dejar en portería...">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="soft-panel p-4">
                <h2 class="h5 fw-bold mb-3">Tu pedido ({{ $cart->total_items }})</h2>
                <ul class="list-group list-group-flush mb-3">
                    @foreach($cart->items as $item)
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold small">{{ $item->product->name }}</div>
                                <div class="text-secondary small">{{ $item->quantity }} × {{ number_format($item->unit_price, 2, ',', '.') }} €</div>
                            </div>
                            <span class="fw-bold small">{{ number_format($item->subtotal, 2, ',', '.') }} €</span>
                        </li>
                    @endforeach
                </ul>

                <div class="d-flex justify-content-between small text-secondary mb-1">
                    <span>Subtotal</span>
                    <span>{{ number_format($subtotal, 2, ',', '.') }} €</span>
                </div>
                <div class="d-flex justify-content-between small text-secondary mb-2">
                    <span>Envío</span>
                    <span>{{ $shippingCost == 0 ? 'GRATIS' : number_format($shippingCost, 2, ',', '.') . ' €' }}</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between fs-4 fw-bold mb-4">
                    <span>Total</span>
                    <span class="text-danger">{{ number_format($total, 2, ',', '.') }} €</span>
                </div>

                <button type="submit" data-track="checkout_confirm_order" class="btn btn-success btn-lg rounded-pill w-100 fw-bold">
                    <i class="bi bi-check2-circle me-1"></i>Confirmar pedido
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
