@extends('layouts.app')

@section('title', 'PokéPrint 3D — Figuras 3D de Pokémon')

@section('content')
<div class="container pt-3">
    <!-- Hero Banner -->
    <section class="hero-box p-4 p-lg-5 mb-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <span class="badge rounded-pill text-bg-warning text-dark px-3 py-2 mb-3 fw-semibold">
                    <i class="bi bi-stars me-1"></i> Figuras 3D pintadas a mano
                </span>
                <h1 class="display-5 fw-bold mb-3" style="line-height: 1.12;">
                    Tus Pokémon favoritos en <span style="color: var(--poke-red);">figuras 3D</span>
                </h1>
                <p class="lead text-secondary fs-6 mb-4">
                    Impresas en resina de alta definición y listas para decorar tu escritorio o estantería. Compra fácil, envío protegido y seguimiento en todo momento.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('products.index') }}" data-track="hero_cta_catalog" class="btn btn-poke btn-lg">
                        Ver todas las figuras <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a href="{{ route('products.index', ['category' => 'Clásicos']) }}" data-track="hero_cta_classics" class="btn btn-poke-outline btn-lg">
                        Ver Clásicos
                    </a>
                </div>
                <div class="d-flex flex-wrap gap-4 mt-4 pt-3 border-top text-secondary small">
                    <span><i class="bi bi-truck text-danger me-1"></i> Envío gratis +60 €</span>
                    <span><i class="bi bi-shield-check text-success me-1"></i> Pago seguro</span>
                    <span><i class="bi bi-box-seam text-primary me-1"></i> Embalaje anti-golpes</span>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                @php $heroProduct = $featured->first(); @endphp
                @if($heroProduct)
                    <a href="{{ route('products.show', ['product' => $heroProduct->slug, 'from' => 'hero_spotlight']) }}"
                       data-track="hero_spotlight_click"
                       data-product-id="{{ $heroProduct->id }}"
                       class="d-inline-block text-decoration-none">
                        <div class="bg-white p-3 rounded-4 shadow-sm border d-inline-block" style="max-width: 390px;">
                            <img src="{{ $heroProduct->image_url }}" alt="{{ $heroProduct->name }}" class="img-fluid rounded-4 mb-3">
                            <div class="d-flex justify-content-between align-items-center text-start px-2">
                                <div>
                                    <div class="small text-danger fw-semibold">Figura destacada</div>
                                    <div class="fw-bold text-dark fs-5">{{ $heroProduct->name }}</div>
                                </div>
                                <span class="badge rounded-pill text-bg-danger fs-6 px-3 py-2">
                                    {{ number_format($heroProduct->price, 2, ',', '.') }} €
                                </span>
                            </div>
                        </div>
                    </a>
                @endif
            </div>
        </div>
    </section>

    <!-- Category Pills -->
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 fw-bold mb-0">Explorar por tipo</h2>
            <a href="{{ route('products.index') }}" class="text-danger text-decoration-none fw-semibold small">Ver catálogo completo →</a>
        </div>
        @php
            $icons = [
                'Fuego' => '🔥',
                'Agua' => '💧',
                'Eléctrico' => '⚡',
                'Planta' => '🌿',
                'Fantasma' => '👻',
                'Legendarios' => '✨',
                'Clásicos' => '⭐',
            ];
        @endphp
        <div class="d-flex flex-wrap gap-2">
            @foreach(\App\Models\Product::categories() as $cat)
                <a href="{{ route('products.index', ['category' => $cat]) }}"
                   data-track="category_pill"
                   data-track-key="category_click"
                   class="cat-pill">
                    <span>{{ $icons[$cat] ?? '🎯' }}</span>
                    <span>{{ $cat }}</span>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Featured Figures -->
    <section>
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="h3 fw-bold mb-1">Figuras más populares</h2>
                <p class="text-secondary small mb-0">Las favoritas de nuestra comunidad de entrenadores</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">Ver todas</a>
        </div>

        <div class="row g-4">
            @foreach($featured as $product)
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="poke-card h-100 d-flex flex-column">
                        <a href="{{ route('products.show', ['product' => $product->slug, 'from' => 'home_featured']) }}"
                           data-track="featured_card"
                           data-track-key="product_click"
                           data-product-id="{{ $product->id }}"
                           class="poke-img-stage d-block">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                            @if($product->discount_percent)
                                <span class="badge text-bg-danger position-absolute top-0 start-0 m-3 rounded-pill px-2.5 py-1.5">
                                    -{{ $product->discount_percent }}%
                                </span>
                            @endif
                        </a>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <span class="small fw-semibold text-danger mb-1">{{ $product->category }}</span>
                            <h3 class="h5 fw-bold mb-2">
                                <a href="{{ route('products.show', ['product' => $product->slug, 'from' => 'home_featured']) }}" class="text-dark text-decoration-none">
                                    {{ $product->name }}
                                </a>
                            </h3>
                            <p class="text-secondary small mb-3">{{ \Illuminate\Support\Str::limit($product->description, 85) }}</p>
                            <div class="mt-auto d-flex align-items-center justify-content-between pt-3 border-top">
                                <div>
                                    <span class="fs-5 fw-bold text-dark">{{ number_format($product->price, 2, ',', '.') }} €</span>
                                    @if($product->original_price)
                                        <span class="small text-secondary text-decoration-line-through ms-1">{{ number_format($product->original_price, 2, ',', '.') }} €</span>
                                    @endif
                                </div>
                                <a href="{{ route('products.show', ['product' => $product->slug, 'from' => 'home_featured']) }}"
                                   data-track="featured_view_btn"
                                   data-product-id="{{ $product->id }}"
                                   class="btn btn-poke btn-sm px-3">
                                    Ver figura
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
