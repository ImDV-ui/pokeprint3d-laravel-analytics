@extends('layouts.app')

@section('title', 'Finalizar Compra — PolyForge 3D')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-3xl font-black text-white mb-2">Finalizar compra</h1>
    <p class="text-sm text-slate-400 mb-8">Completa tus datos de envío y método de pago para iniciar la impresión y envío de tus figuras.</p>

    @if($errors->any())
        <div class="mb-6 rounded-xl border border-rose-500/30 bg-rose-500/10 p-4 text-xs text-rose-300 space-y-1">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('checkout.store') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        @csrf

        <div class="lg:col-span-7 space-y-6">
            <div class="rounded-2xl border border-slate-800 bg-forge-900 p-6 space-y-4">
                <h2 class="text-lg font-bold text-white">1. Dirección de envío</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Nombre receptor *</label>
                        <input type="text" name="shipping_name" value="{{ old('shipping_name', $user->name) }}" required
                               onfocus="window.PolyForgeTrack && window.PolyForgeTrack('checkout_step_shipping', {metadata:{field:'shipping_name'}})"
                               class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Email confirmación *</label>
                        <input type="email" name="shipping_email" value="{{ old('shipping_email', $user->email) }}" required
                               class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Teléfono</label>
                        <input type="text" name="shipping_phone" value="{{ old('shipping_phone', $user->phone) }}"
                               class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Dirección *</label>
                        <input type="text" name="shipping_address" value="{{ old('shipping_address', $user->address) }}" required placeholder="Calle, número, piso..."
                               class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Ciudad *</label>
                        <input type="text" name="shipping_city" value="{{ old('shipping_city', $user->city) }}" required
                               class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Código Postal *</label>
                        <input type="text" name="shipping_postal_code" value="{{ old('shipping_postal_code', $user->postal_code) }}" required
                               class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-800 bg-forge-900 p-6 space-y-4">
                <h2 class="text-lg font-bold text-white">2. Método de pago</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @foreach(['card' => '💳 Tarjeta', 'paypal' => '🅿️ PayPal', 'bizum' => '📱 Bizum'] as $val => $label)
                        <label class="cursor-pointer rounded-xl border border-slate-700 bg-forge-950 p-3.5 flex items-center gap-2.5 has-[:checked]:border-cyan-400 has-[:checked]:bg-cyan-500/10">
                            <input type="radio" name="payment_method" value="{{ $val }}" @checked(old('payment_method', 'card') === $val)
                                   onchange="window.PolyForgeTrack && window.PolyForgeTrack('checkout_step_payment', {metadata:{method:'{{ $val }}'}})"
                                   class="text-cyan-500 focus:ring-cyan-500">
                            <span class="text-sm font-semibold text-white">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Notas para el taller 3D (opcional)</label>
                    <textarea name="notes" rows="2" placeholder="Ej: Regalo, dejar en portería..."
                              class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2 text-sm text-white focus:outline-none focus:border-cyan-500">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <aside class="lg:col-span-5">
            <div class="rounded-2xl border border-slate-800 bg-forge-900 p-6 sticky top-20 space-y-4">
                <h2 class="text-lg font-bold text-white">Tu pedido ({{ $cart->total_items }} figuras)</h2>

                <div class="divide-y divide-slate-800 max-h-64 overflow-y-auto pr-1">
                    @foreach($cart->items as $item)
                        <div class="py-3 flex items-center justify-between gap-3 text-sm">
                            <div class="min-w-0">
                                <div class="font-semibold text-white truncate">{{ $item->product->name }}</div>
                                <div class="text-xs text-slate-400">{{ $item->quantity }} × {{ number_format($item->unit_price, 2, ',', '.') }} €</div>
                            </div>
                            <div class="font-bold text-slate-200 shrink-0">{{ number_format($item->subtotal, 2, ',', '.') }} €</div>
                        </div>
                    @endforeach
                </div>

                <div class="space-y-2 text-sm border-t border-slate-800 pt-4">
                    <div class="flex justify-between text-slate-300">
                        <span>Subtotal</span>
                        <span>{{ number_format($subtotal, 2, ',', '.') }} €</span>
                    </div>
                    <div class="flex justify-between text-slate-300">
                        <span>Envío</span>
                        <span>{{ $shippingCost == 0 ? 'GRATIS' : number_format($shippingCost, 2, ',', '.') . ' €' }}</span>
                    </div>
                    <div class="flex justify-between text-xs text-slate-500">
                        <span>IVA incluido (21%)</span>
                        <span>{{ number_format($tax, 2, ',', '.') }} €</span>
                    </div>
                    <div class="flex justify-between text-xl font-black text-white pt-3 border-t border-slate-800">
                        <span>Total a pagar</span>
                        <span class="text-cyan-400">{{ number_format($total, 2, ',', '.') }} €</span>
                    </div>
                </div>

                <button type="submit" data-track="checkout_confirm_order" class="w-full py-3.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-black text-sm transition shadow-lg shadow-emerald-500/20">
                    Confirmar y pagar pedido
                </button>
            </div>
        </aside>
    </form>
</div>
@endsection
