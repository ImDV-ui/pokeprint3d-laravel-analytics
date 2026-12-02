@extends('layouts.app')

@section('title', 'Mis Pedidos — PolyForge 3D')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-3xl font-black text-white mb-2">Mis Pedidos</h1>
    <p class="text-sm text-slate-400 mb-8">Consulta el estado de impresión 3D y envío de todas tus compras.</p>

    @if($orders->isEmpty())
        <div class="rounded-2xl border border-slate-800 bg-forge-900 p-12 text-center">
            <h2 class="text-lg font-bold text-white mb-2">Todavía no has realizado ningún pedido</h2>
            <p class="text-sm text-slate-400 mb-5">Explora nuestro catálogo y haz tu primera compra.</p>
            <a href="{{ route('products.index') }}" class="inline-block px-5 py-2.5 rounded-xl bg-cyan-500 text-slate-950 font-bold text-sm">Ver catálogo</a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="rounded-2xl border border-slate-800 bg-forge-900 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="font-mono font-bold text-white">{{ $order->order_number }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-cyan-500/15 text-cyan-300">
                                {{ \App\Models\Order::statusLabels()[$order->status] ?? $order->status }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-indigo-500/15 text-indigo-300">
                                Envío: {{ \App\Models\Order::shippingStatusLabels()[$order->shipping_status] ?? $order->shipping_status }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-400">
                            {{ $order->created_at->format('d/m/Y H:i') }} · {{ $order->items->sum('quantity') }} figura(s)
                            @if($order->tracking_code)
                                · Tracking: <span class="font-mono text-slate-200">{{ $order->tracking_code }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <div class="text-lg font-black text-white">{{ number_format($order->total, 2, ',', '.') }} €</div>
                        </div>
                        <a href="{{ route('orders.show', $order) }}" data-track="orders_view_detail" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-cyan-500 hover:text-slate-950 text-xs font-bold transition">
                            Ver seguimiento →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
