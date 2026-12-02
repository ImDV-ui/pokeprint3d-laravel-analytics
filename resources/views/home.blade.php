@extends('layouts.app')

@section('title', 'PolyForge 3D — Tienda de Figuras 3D de Colección')

@section('content')
<section class="relative overflow-hidden border-b border-slate-800/80">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-cyan-500/15 via-forge-950 to-forge-950 pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 relative grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7 space-y-6">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-cyan-500/10 text-cyan-300 border border-cyan-500/25">
                <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                Impresión 3D en Resina 8K · Envíos Asegurados
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white leading-tight">
                Figuras 3D de colección con <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-indigo-400">detalle micrométrico</span>
            </h1>
            <p class="text-slate-300 text-lg max-w-2xl leading-relaxed">
                Mechas, dragones, bustos DIY para pintores y ediciones numeradas impresas bajo demanda en resina 8K y pintadas a mano en nuestro taller.
            </p>
            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ route('products.index') }}" data-track="hero_cta_catalog" class="px-6 py-3.5 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold text-sm transition shadow-lg shadow-cyan-500/25">
                    Explorar Catálogo 3D
                </a>
                <a href="{{ route('products.index', ['category' => 'Edición Limitada']) }}" data-track="hero_cta_limited" class="px-6 py-3.5 rounded-xl bg-forge-800 hover:bg-slate-800 border border-slate-700 text-white font-semibold text-sm transition">
                    Ver Ediciones Limitadas
                </a>
            </div>
            <div class="grid grid-cols-3 gap-4 pt-6 border-t border-slate-800/80 max-w-lg">
                <div>
                    <div class="text-2xl font-black text-white">{{ $stats['figures'] }}</div>
                    <div class="text-xs text-slate-400">Esculturas 3D</div>
                </div>
                <div>
                    <div class="text-2xl font-black text-cyan-400">22 µm</div>
                    <div class="text-xs text-slate-400">Precisión Resina 8K</div>
                </div>
                <div>
                    <div class="text-2xl font-black text-indigo-400">{{ number_format($stats['events_tracked']) }}</div>
                    <div class="text-xs text-slate-400">Eventos Analíticos</div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="relative rounded-2xl overflow-hidden border border-slate-800 bg-forge-900 shadow-2xl shadow-cyan-500/10">
                <img src="/images/products/titan-mecha.jpg" alt="Titan Vanguard MK-IV Mecha" class="w-full h-[380px] object-cover">
                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-forge-950 via-forge-950/85 to-transparent p-5 flex items-end justify-between">
                    <div>
                        <span class="text-[11px] uppercase tracking-wider text-cyan-400 font-semibold">Destacado del mes</span>
                        <h3 class="text-white font-bold text-lg">Titan Vanguard MK-IV Mecha</h3>
                        <p class="text-slate-400 text-xs">Escala 1:8 · Resina 8K · 28h de impresión</p>
                    </div>
                    <a href="{{ route('products.show', ['product' => 'titan-vanguard-mk-iv-mecha', 'from' => 'hero_spotlight']) }}" data-track="hero_spotlight_click" class="px-4 py-2 rounded-lg bg-white text-slate-950 font-bold text-xs hover:bg-cyan-300 transition">
                        149,90 €
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Strip -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-white">Explorar por Categoría</h2>
        <a href="{{ route('products.index') }}" class="text-sm text-cyan-400 hover:text-cyan-300">Ver todo →</a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        @foreach(\App\Models\Product::categories() as $cat)
            <a href="{{ route('products.index', ['category' => $cat]) }}"
               data-track="category_pill"
               data-track-key="category_click"
               class="group rounded-xl border border-slate-800 bg-forge-900/80 hover:border-cyan-500/50 hover:bg-forge-800 p-4 transition">
                <div class="text-sm font-semibold text-white group-hover:text-cyan-300 transition">{{ $cat }}</div>
                <div class="text-xs text-slate-400 mt-1">{{ $categories[$cat] ?? 0 }} figuras</div>
            </a>
        @endforeach
    </div>
</section>

<!-- Featured Products -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-white">Figuras Destacadas</h2>
            <p class="text-sm text-slate-400">Las piezas más valoradas y coleccionadas esta semana</p>
        </div>
        <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-lg border border-slate-700 hover:border-cyan-500/50 text-sm text-slate-200 transition">
            Ir al buscador completo
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($featured as $product)
            <article class="group rounded-2xl border border-slate-800 bg-forge-900/90 overflow-hidden hover:border-cyan-500/50 transition flex flex-col">
                <a href="{{ route('products.show', ['product' => $product->slug, 'from' => 'home_featured']) }}"
                   data-track="featured_card"
                   data-track-key="product_click"
                   data-product-id="{{ $product->id }}"
                   class="relative block aspect-[4/3] bg-forge-950 overflow-hidden">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    @if($product->discount_percent)
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md text-xs font-bold bg-rose-500 text-white">
                            -{{ $product->discount_percent }}%
                        </span>
                    @endif
                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-md text-[11px] font-semibold bg-forge-950/85 text-cyan-300 border border-slate-700">
                        {{ $product->scale }}
                    </span>
                </a>
                <div class="p-5 flex-1 flex flex-col">
                    <div class="text-xs text-cyan-400 font-medium mb-1">{{ $product->category }}</div>
                    <h3 class="font-bold text-white text-lg leading-snug mb-2">
                        <a href="{{ route('products.show', ['product' => $product->slug, 'from' => 'home_featured']) }}" class="hover:text-cyan-300 transition">
                            {{ $product->name }}
                        </a>
                    </h3>
                    <p class="text-xs text-slate-400 mb-4 line-clamp-2">{{ $product->description }}</p>
                    <div class="mt-auto flex items-center justify-between pt-3 border-t border-slate-800/80">
                        <div>
                            <span class="text-xl font-black text-white">{{ number_format($product->price, 2, ',', '.') }} €</span>
                            @if($product->original_price)
                                <span class="text-xs text-slate-500 line-through ml-1.5">{{ number_format($product->original_price, 2, ',', '.') }} €</span>
                            @endif
                        </div>
                        <a href="{{ route('products.show', ['product' => $product->slug, 'from' => 'home_featured']) }}"
                           data-track="featured_view_btn"
                           data-product-id="{{ $product->id }}"
                           class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-cyan-500 hover:text-slate-950 text-xs font-semibold transition">
                            Ver figura
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endsection
