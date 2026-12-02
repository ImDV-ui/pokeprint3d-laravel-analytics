@extends('layouts.app')

@section('title', 'Mis Pedidos — PokéPrint 3D')

@section('content')
<div class="container py-4">
    <h1 class="h2 fw-bold mb-1">Mis Pedidos</h1>
    <p class="text-secondary small mb-4">Revisa el estado de envío de todas tus figuras 3D.</p>

    @if($orders->isEmpty())
        <div class="soft-panel p-5 text-center">
            <h2 class="h5 fw-bold mb-2">Aún no tienes pedidos</h2>
            <p class="text-secondary small mb-4">Cuando compres una figura aparecerá aquí con su seguimiento.</p>
            <a href="{{ route('products.index') }}" class="btn btn-poke">Ver figuras</a>
        </div>
    @else
        <div class="d-flex flex-column gap-3">
            @foreach($orders as $order)
                <div class="soft-panel p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <span class="fw-bold">{{ $order->order_number }}</span>
                            <span class="badge rounded-pill text-bg-light border text-dark">{{ \App\Models\Order::statusLabels()[$order->status] ?? $order->status }}</span>
                            <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary">
                                Envío: {{ \App\Models\Order::shippingStatusLabels()[$order->shipping_status] ?? $order->shipping_status }}
                            </span>
                        </div>
                        <div class="small text-secondary">
                            {{ $order->created_at->format('d/m/Y H:i') }} · {{ $order->items->sum('quantity') }} figura(s)
                            @if($order->tracking_code) · Tracking: <code>{{ $order->tracking_code }}</code> @endif
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="fs-5 fw-bold">{{ number_format($order->total, 2, ',', '.') }} €</span>
                        <a href="{{ route('orders.show', $order) }}" data-track="orders_view_detail" class="btn btn-outline-dark btn-sm rounded-pill px-3 fw-semibold">
                            Ver detalle →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-4 d-flex justify-content-center">{{ $orders->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
