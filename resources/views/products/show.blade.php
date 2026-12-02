@extends('layouts.app')

@section('title', $product->name . ' — PolyForge 3D')

@push('meta')
    <meta name="analytics-product-id" content="{{ $product->id }}">
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <nav class="text-xs text-slate-400 mb-6 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-white">Inicio</a>
        <span>/</span>
        <a href="{{ route('products.index', ['category' => $product->category]) }}" class="hover:text-white">{{ $product->category }}</a>
        <span>/</span>
        <span class="text-slate-200">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Studio Visual -->
        <div class="lg:col-span-6">
            <div class="relative rounded-2xl border border-slate-800 bg-forge-900 overflow-hidden group">
                <img id="product-main-img" src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full aspect-square object-cover transition duration-500">
                @if($product->discount_percent)
                    <span class="absolute top-4 left-4 px-3 py-1 rounded-lg text-xs font-black bg-rose-500 text-white">
                        AHORRA {{ $product->discount_percent }}%
                    </span>
                @endif
                <button type="button" id="zoom-toggle-btn"
                        data-track="product_zoom_image"
                        data-track-key="product_spec_click"
                        data-product-id="{{ $product->id }}"
                        class="absolute bottom-4 right-4 px-3 py-1.5 rounded-lg bg-forge-950/85 hover:bg-cyan-500 hover:text-slate-950 border border-slate-700 text-xs font-semibold transition">
                    🔍 Ampliar vista 3D
                </button>
            </div>
        </div>

        <!-- Product Info & Buy Box -->
        <div class="lg:col-span-6 flex flex-col">
            <div class="flex items-center gap-2 text-xs mb-2">
                <span class="px-2.5 py-1 rounded-md bg-cyan-500/15 text-cyan-300 font-semibold">{{ $product->category }}</span>
                <span class="px-2.5 py-1 rounded-md bg-slate-800 text-slate-300 font-mono">SKU: {{ $product->sku }}</span>
                <span class="text-slate-400 ml-auto">👁 {{ $productViewsCount }} vistas</span>
            </div>

            <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight mb-4">{{ $product->name }}</h1>

            <div class="flex items-baseline gap-3 mb-6">
                <span class="text-4xl font-black text-white">{{ number_format($product->price, 2, ',', '.') }} €</span>
                @if($product->original_price)
                    <span class="text-lg text-slate-500 line-through">{{ number_format($product->original_price, 2, ',', '.') }} €</span>
                @endif
                <span class="text-xs text-emerald-400 font-semibold ml-auto">
                    @if($product->stock > 0)
                        ● En stock ({{ $product->stock }} uds.)
                    @else
                        ● Agotado
                    @endif
                </span>
            </div>

            <p class="text-slate-300 leading-relaxed mb-6">{{ $product->description }}</p>

            <!-- 3D Technical Specs Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-6">
                <div class="rounded-xl border border-slate-800 bg-forge-900 p-3">
                    <div class="text-[11px] text-slate-400 uppercase">Escala</div>
                    <div class="font-bold text-white text-sm mt-0.5">{{ $product->scale }}</div>
                </div>
                <div class="rounded-xl border border-slate-800 bg-forge-900 p-3">
                    <div class="text-[11px] text-slate-400 uppercase">Altura</div>
                    <div class="font-bold text-white text-sm mt-0.5">{{ $product->height_cm }} cm</div>
                </div>
                <div class="rounded-xl border border-slate-800 bg-forge-900 p-3">
                    <div class="text-[11px] text-slate-400 uppercase">Impresión 3D</div>
                    <div class="font-bold text-white text-sm mt-0.5">{{ $product->print_hours }} horas</div>
                </div>
                <div class="rounded-xl border border-slate-800 bg-forge-900 p-3 col-span-2 sm:col-span-2">
                    <div class="text-[11px] text-slate-400 uppercase">Material</div>
                    <div class="font-bold text-cyan-300 text-sm mt-0.5">{{ $product->material }}</div>
                </div>
                <div class="rounded-xl border border-slate-800 bg-forge-900 p-3">
                    <div class="text-[11px] text-slate-400 uppercase">Acabado</div>
                    <div class="font-bold text-white text-sm mt-0.5">{{ $product->finish }}</div>
                </div>
            </div>

            <!-- Add to Cart Form -->
            @auth
                <form method="POST" action="{{ route('cart.add', $product->slug) }}" class="space-y-3 mb-8">
                    @csrf
                    <div class="flex items-center gap-3">
                        <label class="text-xs font-semibold uppercase text-slate-400">Cantidad</label>
                        <input type="number" name="quantity" value="1" min="1" max="{{ max(1, $product->stock) }}"
                               class="w-24 rounded-lg bg-forge-900 border border-slate-700 px-3 py-2 text-sm text-white text-center focus:outline-none focus:border-cyan-500">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <button type="submit" name="buy_now" value="0" @disabled($product->stock < 1)
                                data-track="product_add_to_cart"
                                data-product-id="{{ $product->id }}"
                                class="py-3.5 px-5 rounded-xl bg-cyan-500 hover:bg-cyan-400 disabled:opacity-40 text-slate-950 font-bold text-sm transition shadow-lg shadow-cyan-500/20">
                            Añadir al carrito
                        </button>
                        <button type="submit" name="buy_now" value="1" @disabled($product->stock < 1)
                                data-track="product_buy_now"
                                data-product-id="{{ $product->id }}"
                                class="py-3.5 px-5 rounded-xl bg-indigo-600 hover:bg-indigo-500 disabled:opacity-40 text-white font-bold text-sm transition">
                            Comprar ahora
                        </button>
                    </div>
                </form>
            @else
                <div class="rounded-xl border border-slate-800 bg-forge-900 p-4 mb-8 flex items-center justify-between gap-4">
                    <p class="text-sm text-slate-300">Inicia sesión o crea una cuenta para añadir esta figura a tu carrito.</p>
                    <a href="{{ route('login') }}" data-track="product_guest_login" class="shrink-0 px-4 py-2 rounded-lg bg-cyan-500 text-slate-950 font-bold text-xs">
                        Iniciar sesión
                    </a>
                </div>
            @endauth

            <!-- Interactive Tracked Spec Tabs -->
            <div class="rounded-2xl border border-slate-800 bg-forge-900 overflow-hidden">
                <div class="flex border-b border-slate-800 text-xs font-semibold">
                    <button type="button" data-tab="specs" data-track="tab_specs_3d" data-track-key="product_spec_click" data-product-id="{{ $product->id }}"
                            class="tab-btn flex-1 py-3 px-4 text-cyan-400 border-b-2 border-cyan-400 bg-forge-800/50">
                        Especificaciones 3D
                    </button>
                    <button type="button" data-tab="shipping" data-track="tab_shipping" data-track-key="product_spec_click" data-product-id="{{ $product->id }}"
                            class="tab-btn flex-1 py-3 px-4 text-slate-400 hover:text-white">
                        Envío Protegido
                    </button>
                    <button type="button" data-tab="care" data-track="tab_resin_care" data-track-key="product_spec_click" data-product-id="{{ $product->id }}"
                            class="tab-btn flex-1 py-3 px-4 text-slate-400 hover:text-white">
                        Cuidados Resina
                    </button>
                </div>
                <div class="p-4 text-xs text-slate-300 leading-relaxed">
                    <div id="tab-specs" class="tab-panel">
                        Impresión por estereolitografía LCD 8K con capas de 22 micras, curado UV dual de 360° y control de calidad pieza por pieza antes del embalaje.
                    </div>
                    <div id="tab-shipping" class="tab-panel hidden">
                        Envío gratuito a partir de 120 €. Embalaje con espuma troquelada de alta densidad, seguimiento en tiempo real y seguro contra roturas incluido.
                    </div>
                    <div id="tab-care" class="tab-panel hidden">
                        Evitar exposición prolongada a luz solar directa. Limpiar el polvo con pincel de cerdas suaves o aire comprimido a baja presión.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Figures -->
    @if($related->isNotEmpty())
        <section class="mt-16 pt-10 border-t border-slate-800">
            <h2 class="text-xl font-bold text-white mb-6">Otras figuras que podrían interesarte</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($related as $rel)
                    <a href="{{ route('products.show', ['product' => $rel->slug, 'from' => 'related_products']) }}"
                       data-track="related_product_click"
                       data-track-key="product_click"
                       data-product-id="{{ $rel->id }}"
                       class="group rounded-xl border border-slate-800 bg-forge-900 overflow-hidden hover:border-cyan-500/50 transition">
                        <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}" class="w-full aspect-[4/3] object-cover group-hover:scale-105 transition">
                        <div class="p-3.5">
                            <div class="text-[11px] text-cyan-400">{{ $rel->category }}</div>
                            <div class="font-bold text-white text-sm truncate mt-0.5">{{ $rel->name }}</div>
                            <div class="font-black text-slate-200 text-sm mt-1">{{ number_format($rel->price, 2, ',', '.') }} €</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.tab-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tab-btn').forEach(b => {
                b.classList.remove('text-cyan-400', 'border-b-2', 'border-cyan-400', 'bg-forge-800/50');
                b.classList.add('text-slate-400');
            });
            btn.classList.add('text-cyan-400', 'border-b-2', 'border-cyan-400', 'bg-forge-800/50');
            btn.classList.remove('text-slate-400');
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
            document.getElementById('tab-' + btn.dataset.tab)?.classList.remove('hidden');
        });
    });

    const zoomBtn = document.getElementById('zoom-toggle-btn');
    const mainImg = document.getElementById('product-main-img');
    if (zoomBtn && mainImg) {
        let zoomed = false;
        zoomBtn.addEventListener('click', () => {
            zoomed = !zoomed;
            mainImg.classList.toggle('scale-125', zoomed);
            zoomBtn.textContent = zoomed ? '🔍 Restablecer vista' : '🔍 Ampliar vista 3D';
        });
    }
</script>
@endpush
