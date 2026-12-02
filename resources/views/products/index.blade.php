@extends('layouts.app')

@section('title', 'Catálogo de Figuras Pokémon — PokéPrint 3D')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h2 fw-bold mb-1">Catálogo de Figuras 3D</h1>
            <p class="text-secondary small mb-0">
                {{ $products->total() }} figura(s) disponible(s)
                @if($filters['q']) para «<strong>{{ $filters['q'] }}</strong>» @endif
            </p>
        </div>
        @if(collect($filters)->except('sort')->filter()->isNotEmpty())
            <a href="{{ route('products.index') }}" data-track="catalog_clear_filters" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                <i class="bi bi-x-circle me-1"></i>Quitar filtros
            </a>
        @endif
    </div>

    <!-- Simple Top Filter Bar -->
    <form method="GET" action="{{ route('products.index') }}" class="soft-panel p-3 p-md-4 mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label small fw-semibold text-secondary mb-1">Buscar</label>
                <input type="text" name="q" value="{{ $filters['q'] }}" class="form-control rounded-pill" placeholder="Ej: Pikachu, Charizard, Gengar...">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold text-secondary mb-1">Tipo</label>
                <select name="category" class="form-select rounded-pill">
                    <option value="">Todos</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" @selected($filters['category'] === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold text-secondary mb-1">Acabado</label>
                <select name="finish" class="form-select rounded-pill">
                    <option value="">Todos</option>
                    @foreach($finishes as $fin)
                        <option value="{{ $fin }}" @selected($filters['finish'] === $fin)>{{ $fin }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold text-secondary mb-1">Ordenar</label>
                <select name="sort" class="form-select rounded-pill">
                    <option value="featured" @selected($filters['sort'] === 'featured')>Destacados</option>
                    <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Más baratos</option>
                    <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Más caros</option>
                    <option value="newest" @selected($filters['sort'] === 'newest')>Novedades</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <button type="submit" data-track="catalog_apply_filters" class="btn btn-poke w-100">
                    <i class="bi bi-funnel me-1"></i>Filtrar
                </button>
            </div>
        </div>
    </form>

    @if($products->isEmpty())
        <div class="soft-panel p-5 text-center">
            <div class="display-4 mb-2">🔍</div>
            <h2 class="h4 fw-bold mb-2">No encontramos esa figura</h2>
            <p class="text-secondary small mb-4">Prueba con otro nombre o mira todo nuestro catálogo.</p>
            <a href="{{ route('products.index') }}" class="btn btn-poke">Ver todas las figuras</a>
        </div>
    @else
        <div class="row g-4">
            @foreach($products as $product)
                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <div class="poke-card h-100 d-flex flex-column">
                        <a href="{{ route('products.show', ['product' => $product->slug, 'from' => 'catalog_grid']) }}"
                           data-track="catalog_card_click"
                           data-track-key="product_click"
                           data-product-id="{{ $product->id }}"
                           class="poke-img-stage d-block">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                            @if($product->discount_percent)
                                <span class="badge text-bg-danger position-absolute top-0 start-0 m-2.5 rounded-pill">
                                    -{{ $product->discount_percent }}%
                                </span>
                            @endif
                        </a>
                        <div class="p-3.5 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center small mb-1">
                                <span class="text-danger fw-semibold">{{ $product->category }}</span>
                                <span class="{{ $product->stock > 0 ? 'text-success' : 'text-secondary' }}">
                                    {{ $product->stock > 0 ? 'En stock' : 'Agotado' }}
                                </span>
                            </div>
                            <h3 class="h6 fw-bold mb-1">
                                <a href="{{ route('products.show', ['product' => $product->slug, 'from' => 'catalog_title']) }}" class="text-dark text-decoration-none">
                                    {{ $product->name }}
                                </a>
                            </h3>
                            <div class="small text-secondary mb-3">{{ $product->height_cm }} cm · {{ $product->finish }}</div>

                            <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top">
                                <div>
                                    <span class="fw-bold fs-5">{{ number_format($product->price, 2, ',', '.') }} €</span>
                                    @if($product->original_price)
                                        <span class="small text-secondary text-decoration-line-through d-block">{{ number_format($product->original_price, 2, ',', '.') }} €</span>
                                    @endif
                                </div>
                                <a href="{{ route('products.show', ['product' => $product->slug, 'from' => 'catalog_btn']) }}"
                                   data-track="catalog_detail_btn"
                                   data-product-id="{{ $product->id }}"
                                   class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-semibold">
                                    Ver
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
