@extends('layouts.app')

@section('title', 'Catálogo de Figuras 3D — PolyForge 3D')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-black text-white">Catálogo de Figuras 3D</h1>
            <p class="text-slate-400 text-sm mt-1">
                Mostrando <span class="text-white font-semibold">{{ $products->total() }}</span> esculturas encontradas
                @if($filters['q']) para «<span class="text-cyan-400">{{ $filters['q'] }}</span>» @endif
            </p>
        </div>
        @if(collect($filters)->except('sort')->filter()->isNotEmpty())
            <a href="{{ route('products.index') }}" data-track="catalog_clear_filters" class="text-xs text-rose-400 hover:text-rose-300 underline">
                Limpiar todos los filtros
            </a>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Sidebar Filters -->
        <aside class="lg:col-span-3">
            <form method="GET" action="{{ route('products.index') }}" class="rounded-2xl border border-slate-800 bg-forge-900 p-5 space-y-5 sticky top-20">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Buscar figura</label>
                    <input type="text" name="q" value="{{ $filters['q'] }}" placeholder="Ej: mecha, dragón, 8K..."
                           class="w-full rounded-lg bg-forge-950 border border-slate-700 px-3.5 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Categoría</label>
                    <select name="category" class="w-full rounded-lg bg-forge-950 border border-slate-700 px-3 py-2 text-sm text-white focus:outline-none focus:border-cyan-500">
                        <option value="">Todas las categorías</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" @selected($filters['category'] === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Material 3D</label>
                    <select name="material" class="w-full rounded-lg bg-forge-950 border border-slate-700 px-3 py-2 text-sm text-white focus:outline-none focus:border-cyan-500">
                        <option value="">Todos los materiales</option>
                        @foreach($materials as $mat)
                            <option value="{{ $mat }}" @selected($filters['material'] === $mat)>{{ $mat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Escala</label>
                        <select name="scale" class="w-full rounded-lg bg-forge-950 border border-slate-700 px-2.5 py-2 text-sm text-white focus:outline-none focus:border-cyan-500">
                            <option value="">Todas</option>
                            @foreach($scales as $sc)
                                <option value="{{ $sc }}" @selected($filters['scale'] === $sc)>{{ $sc }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Acabado</label>
                        <select name="finish" class="w-full rounded-lg bg-forge-950 border border-slate-700 px-2.5 py-2 text-sm text-white focus:outline-none focus:border-cyan-500">
                            <option value="">Todos</option>
                            @foreach($finishes as $fin)
                                <option value="{{ $fin }}" @selected($filters['finish'] === $fin)>{{ $fin }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Precio (€)</label>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="number" step="1" name="price_min" value="{{ $filters['price_min'] }}" placeholder="Mín"
                               class="w-full rounded-lg bg-forge-950 border border-slate-700 px-3 py-2 text-sm text-white focus:outline-none focus:border-cyan-500">
                        <input type="number" step="1" name="price_max" value="{{ $filters['price_max'] }}" placeholder="Máx"
                               class="w-full rounded-lg bg-forge-950 border border-slate-700 px-3 py-2 text-sm text-white focus:outline-none focus:border-cyan-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Ordenar por</label>
                    <select name="sort" class="w-full rounded-lg bg-forge-950 border border-slate-700 px-3 py-2 text-sm text-white focus:outline-none focus:border-cyan-500">
                        <option value="featured" @selected($filters['sort'] === 'featured')>Destacados</option>
                        <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Precio: menor a mayor</option>
                        <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Precio: mayor a menor</option>
                        <option value="height_desc" @selected($filters['sort'] === 'height_desc')>Mayor altura (cm)</option>
                        <option value="newest" @selected($filters['sort'] === 'newest')>Novedades</option>
                    </select>
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-300 cursor-pointer">
                    <input type="checkbox" name="in_stock" value="1" @checked($filters['in_stock']) class="rounded border-slate-700 bg-forge-950 text-cyan-500 focus:ring-cyan-500">
                    Solo disponibles en stock
                </label>

                <button type="submit" data-track="catalog_apply_filters" class="w-full py-2.5 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold text-sm transition">
                    Aplicar filtros
                </button>
            </form>
        </aside>

        <!-- Product Grid -->
        <div class="lg:col-span-9">
            @if($products->isEmpty())
                <div class="rounded-2xl border border-slate-800 bg-forge-900 p-12 text-center">
                    <div class="text-4xl mb-3">🔍</div>
                    <h2 class="text-xl font-bold text-white mb-2">No encontramos figuras con esos filtros</h2>
                    <p class="text-slate-400 text-sm mb-5">Esta búsqueda sin resultados ha quedado registrada en las analíticas para mejorar el catálogo.</p>
                    <a href="{{ route('products.index') }}" class="inline-block px-5 py-2.5 rounded-xl bg-cyan-500 text-slate-950 font-bold text-sm">
                        Ver todo el catálogo
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        <article class="group rounded-2xl border border-slate-800 bg-forge-900 overflow-hidden hover:border-cyan-500/50 transition flex flex-col">
                            <a href="{{ route('products.show', ['product' => $product->slug, 'from' => 'catalog_grid']) }}"
                               data-track="catalog_card_click"
                               data-track-key="product_click"
                               data-product-id="{{ $product->id }}"
                               class="relative block aspect-[4/3] bg-forge-950 overflow-hidden">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                @if($product->discount_percent)
                                    <span class="absolute top-3 left-3 px-2 py-0.5 rounded text-xs font-bold bg-rose-500 text-white">-{{ $product->discount_percent }}%</span>
                                @endif
                                <span class="absolute bottom-3 left-3 px-2 py-0.5 rounded text-[11px] bg-forge-950/85 text-slate-200 border border-slate-700">
                                    {{ $product->scale }} · {{ $product->height_cm }} cm
                                </span>
                            </a>
                            <div class="p-4 flex-1 flex flex-col">
                                <div class="flex items-center justify-between text-[11px] text-slate-400 mb-1">
                                    <span class="text-cyan-400 font-semibold">{{ $product->category }}</span>
                                    <span>{{ $product->stock > 0 ? "Stock: {$product->stock}" : 'Agotado' }}</span>
                                </div>
                                <h3 class="font-bold text-white text-base leading-snug mb-1">
                                    <a href="{{ route('products.show', ['product' => $product->slug, 'from' => 'catalog_title']) }}" class="hover:text-cyan-300 transition">
                                        {{ $product->name }}
                                    </a>
                                </h3>
                                <p class="text-xs text-slate-400 mb-3">{{ $product->material }} · {{ $product->finish }}</p>

                                <div class="mt-auto pt-3 border-t border-slate-800 flex items-center justify-between gap-2">
                                    <div>
                                        <span class="text-lg font-black text-white">{{ number_format($product->price, 2, ',', '.') }} €</span>
                                        @if($product->original_price)
                                            <span class="block text-[11px] text-slate-500 line-through">{{ number_format($product->original_price, 2, ',', '.') }} €</span>
                                        @endif
                                    </div>
                                    <a href="{{ route('products.show', ['product' => $product->slug, 'from' => 'catalog_btn']) }}"
                                       data-track="catalog_detail_btn"
                                       data-product-id="{{ $product->id }}"
                                       class="px-3 py-2 rounded-lg bg-slate-800 hover:bg-cyan-500 hover:text-slate-950 text-xs font-semibold transition">
                                        Ver detalles
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
