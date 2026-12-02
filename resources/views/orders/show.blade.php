@extends('layouts.app')

@section('title', 'Pedido ' . $order->order_number . ' — PokéPrint 3D')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <a href="{{ route('orders.index') }}" class="text-danger text-decoration-none small fw-semibold">← Volver a mis pedidos</a>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2 mb-4">
                <div>
                    <h1 class="h2 fw-bold mb-0">Pedido {{ $order->order_number }}</h1>
                    <div class="small text-secondary">Realizado el {{ $order->created_at->format('d/m/Y H:i') }}</div>
                </div>
                <span class="badge rounded-pill text-bg-danger px-3 py-2">
                    {{ \App\Models\Order::statusLabels()[$order->status] ?? $order->status }}
                </span>
            </div>

            <!-- Shipping Progress -->
            <div class="soft-panel p-4 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <div class="small text-secondary">Estado de envío</div>
                        <div class="fw-bold fs-5">{{ \App\Models\Order::shippingStatusLabels()[$order->shipping_status] ?? $order->shipping_status }}</div>
                    </div>
                    @if($order->tracking_code)
                        <span class="badge text-bg-light border text-dark px-3 py-2">Tracking: <strong>{{ $order->tracking_code }}</strong></span>
                    @endif
                </div>
                <div class="progress rounded-pill mb-2" style="height: 12px;">
                    <div class="progress-bar bg-success" style="width: {{ $order->shipping_progress }}%"></div>
                </div>
                <div class="d-flex justify-content-between small text-secondary">
                    <span>Pendiente</span>
                    <span>Preparando</span>
                    <span>En tránsito</span>
                    <span>En reparto</span>
                    <span>Entregado</span>
                </div>
            </div>

            <!-- Items -->
            <div class="soft-panel p-4 mb-4">
                <h2 class="h5 fw-bold mb-3">Figuras compradas</h2>
                <ul class="list-group list-group-flush">
                    @foreach($order->items as $item)
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold">{{ $item->product_name }}</div>
                                <div class="small text-secondary">{{ $item->quantity }} × {{ number_format($item->unit_price, 2, ',', '.') }} €</div>
                            </div>
                            <span class="fw-bold">{{ number_format($item->subtotal, 2, ',', '.') }} €</span>
                        </li>
                    @endforeach
                </ul>
                <hr>
                <div class="d-flex justify-content-between small text-secondary mb-1">
                    <span>Subtotal</span>
                    <span>{{ number_format($order->subtotal, 2, ',', '.') }} €</span>
                </div>
                <div class="d-flex justify-content-between small text-secondary mb-2">
                    <span>Envío</span>
                    <span>{{ $order->shipping_cost == 0 ? 'GRATIS' : number_format($order->shipping_cost, 2, ',', '.') . ' €' }}</span>
                </div>
                <div class="d-flex justify-content-between fs-5 fw-bold">
                    <span>Total pagado</span>
                    <span class="text-danger">{{ number_format($order->total, 2, ',', '.') }} €</span>
                </div>
            </div>

            <div class="soft-panel p-4 small text-secondary">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="fw-bold text-dark mb-1">Dirección de entrega</div>
                        <div>{{ $order->shipping_name }}</div>
                        <div>{{ $order->shipping_address }}</div>
                        <div>{{ $order->shipping_postal_code }} {{ $order->shipping_city }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="fw-bold text-dark mb-1">Contacto</div>
                        <div>{{ $order->shipping_email }}</div>
                        @if($order->shipping_phone)<div>{{ $order->shipping_phone }}</div>@endif
                        <div>Pago: <strong class="text-uppercase">{{ $order->payment_method }}</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
