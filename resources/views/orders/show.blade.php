@extends('layouts.app')

@section('title', 'Pedido ' . $order->order_number . ' — PolyForge 3D')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('orders.index') }}" class="text-xs text-cyan-400 hover:underline">← Volver a mis pedidos</a>
            <h1 class="text-3xl font-black text-white mt-1">Pedido {{ $order->order_number }}</h1>
            <p class="text-xs text-slate-400 mt-1">Realizado el {{ $order->created_at->format('d/m/Y H:i') }}</p>
        </div>
        <div class="text-right">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-cyan-500/15 text-cyan-300 border border-cyan-500/30">
                Estado taller: {{ \App\Models\Order::statusLabels()[$order->status] ?? $order->status }}
            </span>
        </div>
    </div>

    <!-- Shipping Status Progress Bar -->
    <div class="rounded-2xl border border-slate-800 bg-forge-900 p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <div class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Estado del envío</div>
                <div class="text-lg font-bold text-white">
                    {{ \App\Models\Order::shippingStatusLabels()[$order->shipping_status] ?? $order->shipping_status }}
                </div>
            </div>
            @if($order->tracking_code)
                <div class="rounded-lg bg-forge-950 border border-slate-800 px-3 py-1.5 text-xs">
                    <span class="text-slate-400">Código tracking:</span>
                    <span class="font-mono font-bold text-cyan-400 ml-1">{{ $order->tracking_code }}</span>
                </div>
            @endif
        </div>

        <div class="h-3 rounded-full bg-forge-950 overflow-hidden">
            <div class="h-full bg-gradient-to-r from-cyan-400 to-emerald-400 rounded-full transition-all" style="width: {{ $order->shipping_progress }}%"></div>
        </div>

        <div class="grid grid-cols-5 text-[11px] text-slate-400 text-center">
            <span class="{{ $order->shipping_progress >= 15 ? 'text-cyan-300 font-semibold' : '' }}">Pendiente</span>
            <span class="{{ $order->shipping_progress >= 35 ? 'text-cyan-300 font-semibold' : '' }}">Preparando</span>
            <span class="{{ $order->shipping_progress >= 65 ? 'text-cyan-300 font-semibold' : '' }}">En tránsito</span>
            <span class="{{ $order->shipping_progress >= 85 ? 'text-cyan-300 font-semibold' : '' }}">En reparto</span>
            <span class="{{ $order->shipping_progress >= 100 ? 'text-emerald-400 font-semibold' : '' }}">Entregado</span>
        </div>
    </div>

    <!-- Purchased Products List -->
    <div class="rounded-2xl border border-slate-800 bg-forge-900 p-6">
        <h2 class="text-lg font-bold text-white mb-4">Figuras compradas</h2>
        <div class="divide-y divide-slate-800">
            @foreach($order->items as $item)
                <div class="py-3.5 flex items-center justify-between gap-4">
                    <div>
                        <div class="font-bold text-white">{{ $item->product_name }}</div>
                        <div class="text-xs text-slate-400">SKU: {{ $item->product_sku ?? 'N/A' }} · {{ $item->quantity }} × {{ number_format($item->unit_price, 2, ',', '.') }} €</div>
                    </div>
                    <div class="font-bold text-slate-200">{{ number_format($item->subtotal, 2, ',', '.') }} €</div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 pt-4 border-t border-slate-800 space-y-1.5 text-sm">
            <div class="flex justify-between text-slate-400">
                <span>Subtotal</span>
                <span>{{ number_format($order->subtotal, 2, ',', '.') }} €</span>
            </div>
            <div class="flex justify-between text-slate-400">
                <span>Envío</span>
                <span>{{ $order->shipping_cost == 0 ? 'GRATIS' : number_format($order->shipping_cost, 2, ',', '.') . ' €' }}</span>
            </div>
            <div class="flex justify-between text-lg font-black text-white pt-2">
                <span>Total pagado</span>
                <span class="text-cyan-400">{{ number_format($order->total, 2, ',', '.') }} €</span>
            </div>
        </div>
    </div>

    <!-- Shipping Address Info -->
    <div class="rounded-2xl border border-slate-800 bg-forge-900 p-6 text-sm text-slate-300 grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <div class="text-xs uppercase text-slate-400 font-semibold mb-1">Dirección de entrega</div>
            <div class="font-semibold text-white">{{ $order->shipping_name }}</div>
            <div>{{ $order->shipping_address }}</div>
            <div>{{ $order->shipping_postal_code }} {{ $order->shipping_city }}</div>
        </div>
        <div>
            <div class="text-xs uppercase text-slate-400 font-semibold mb-1">Contacto y Pago</div>
            <div>{{ $order->shipping_email }}</div>
            @if($order->shipping_phone)<div>{{ $order->shipping_phone }}</div>@endif
            <div class="mt-1">Método: <span class="uppercase font-semibold text-cyan-300">{{ $order->payment_method }}</span></div>
        </div>
    </div>
</div>
@endsection
