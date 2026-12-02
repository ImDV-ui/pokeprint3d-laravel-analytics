@extends('layouts.app')

@section('title', $product->name . ' — PokéPrint 3D')

@push('meta')
    <meta name="analytics-product-id" content="{{ $product->id }}">
@endpush

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-secondary text-decoration-none">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index', ['category' => $product->category]) }}" class="text-secondary text-decoration-none">{{ $product->category }}</a></li>
            <li class="breadcrumb-item active text-dark fw-semibold">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="soft-panel p-4 p-lg-5 mb-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="poke-img-stage rounded-4 border position-relative">
                    <img id="product-main-img" src="{{ $product->image_url }}" alt="{{ $product->name }}" class="rounded-4">
                    @if($product->discount_percent)
                        <span class="badge text-bg-danger position-absolute top-0 start-0 m-3 rounded-pill px-3 py-2">
                            Oferta -{{ $product->discount_percent }}%
                        </span>
                    @endif
                    <button type="button" id="zoom-toggle-btn"
                            data-track="product_zoom_image"
                            data-track-key="product_spec_click"
                            data-product-id="{{ $product->id }}"
                            class="btn btn-light btn-sm rounded-pill shadow-sm position-absolute bottom-0 end-0 m-3">
                        <i class="bi bi-zoom-in me-1"></i>Ampliar
                    </button>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge rounded-pill text-bg-danger bg-opacity-10 text-danger px-3 py-1.5">{{ $product->category }}</span>
                    <span class="small text-secondary ms-auto"><i class="bi bi-eye me-1"></i>{{ $productViewsCount }} visitas</span>
                </div>

                <h1 class="display-6 fw-bold mb-3">{{ $product->name }}</h1>

                <div class="d-flex align-items-baseline gap-2 mb-3">
                    <span class="display-6 fw-bold text-dark">{{ number_format($product->price, 2, ',', '.') }} €</span>
                    @if($product->original_price)
                        <span class="fs-5 text-secondary text-decoration-line-through">{{ number_format($product->original_price, 2, ',', '.') }} €</span>
                    @endif
                    <span class="badge rounded-pill {{ $product->stock > 0 ? 'text-bg-success' : 'text-bg-secondary' }} ms-auto">
                        {{ $product->stock > 0 ? "Disponible ({$product->stock} uds.)" : 'Agotado' }}
                    </span>
                </div>

                <p class="text-secondary mb-4">{{ $product->description }}</p>

                <div class="row g-2 mb-4 text-center">
                    <div class="col-4">
                        <div class="p-2.5 rounded-3 bg-light border">
                            <div class="small text-secondary">Altura</div>
                            <div class="fw-bold small">{{ $product->height_cm }} cm</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2.5 rounded-3 bg-light border">
                            <div class="small text-secondary">Material</div>
                            <div class="fw-bold small">{{ $product->material }}</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2.5 rounded-3 bg-light border">
                            <div class="small text-secondary">Acabado</div>
                            <div class="fw-bold small">{{ $product->finish }}</div>
                        </div>
                    </div>
                </div>

                @auth
                    <form method="POST" action="{{ route('cart.add', $product->slug) }}" class="mb-4">
                        @csrf
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <label class="small fw-semibold text-secondary">Cantidad:</label>
                            <input type="number" name="quantity" value="1" min="1" max="{{ max(1, $product->stock) }}"
                                   class="form-control rounded-pill text-center" style="width: 90px;">
                        </div>
                        <div class="d-grid d-sm-flex gap-2">
                            <button type="submit" name="buy_now" value="0" @disabled($product->stock < 1)
                                    data-track="product_add_to_cart"
                                    data-product-id="{{ $product->id }}"
                                    class="btn btn-poke btn-lg flex-grow-1">
                                <i class="bi bi-bag-plus me-1"></i>Añadir al carrito
                            </button>
                            <button type="submit" name="buy_now" value="1" @disabled($product->stock < 1)
                                    data-track="product_buy_now"
                                    data-product-id="{{ $product->id }}"
                                    class="btn btn-dark btn-lg rounded-pill px-4 fw-semibold">
                                Comprar ya
                            </button>
                        </div>
                    </form>
                @else
                    <div class="alert alert-light border rounded-4 d-flex align-items-center justify-content-between gap-3 mb-4">
                        <span class="small">Inicia sesión para añadir esta figura a tu carrito.</span>
                        <a href="{{ route('login') }}" data-track="product_guest_login" class="btn btn-poke btn-sm">Iniciar sesión</a>
                    </div>
                @endauth

                <!-- Simple Info Accordion -->
                <div class="accordion accordion-flush border rounded-4 overflow-hidden" id="pokeDetailsAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed small fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#accPrint"
                                    data-track="tab_specs_3d" data-track-key="product_spec_click" data-product-id="{{ $product->id }}">
                                <i class="bi bi-printer me-2 text-danger"></i>Detalles de impresión 3D
                            </button>
                        </h2>
                        <div id="accPrint" class="accordion-collapse collapse" data-bs-parent="#pokeDetailsAccordion">
                            <div class="accordion-body small text-secondary">
                                Impresa en {{ $product->material }} con acabado {{ strtolower($product->finish) }}. Tiempo estimado de impresión: {{ $product->print_hours }}h. Referencia: <code>{{ $product->sku }}</code>.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed small fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#accShip"
                                    data-track="tab_shipping" data-track-key="product_spec_click" data-product-id="{{ $product->id }}">
                                <i class="bi bi-truck me-2 text-danger"></i>Envío y protección
                            </button>
                        </h2>
                        <div id="accShip" class="accordion-collapse collapse" data-bs-parent="#pokeDetailsAccordion">
                            <div class="accordion-body small text-secondary">
                                Envío gratis en pedidos desde 60 €. Cada figura va protegida en espuma a medida y con número de seguimiento.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($related->isNotEmpty())
        <section>
            <h2 class="h4 fw-bold mb-3">También te puede gustar</h2>
            <div class="row g-3">
                @foreach($related as $rel)
                    <div class="col-6 col-lg-3">
                        <a href="{{ route('products.show', ['product' => $rel->slug, 'from' => 'related_products']) }}"
                           data-track="related_product_click"
                           data-track-key="product_click"
                           data-product-id="{{ $rel->id }}"
                           class="poke-card d-block text-decoration-none text-dark h-100">
                            <div class="poke-img-stage">
                                <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}">
                            </div>
                            <div class="p-3">
                                <div class="small text-danger fw-semibold">{{ $rel->category }}</div>
                                <div class="fw-bold text-truncate">{{ $rel->name }}</div>
                                <div class="fw-bold text-dark mt-1">{{ number_format($rel->price, 2, ',', '.') }} €</div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
    const zoomBtn = document.getElementById('zoom-toggle-btn');
    const mainImg = document.getElementById('product-main-img');
    if (zoomBtn && mainImg) {
        let zoomed = false;
        zoomBtn.addEventListener('click', () => {
            zoomed = !zoomed;
            mainImg.style.transform = zoomed ? 'scale(1.25)' : 'scale(1)';
            zoomBtn.innerHTML = zoomed ? '<i class="bi bi-zoom-out me-1"></i>Normal' : '<i class="bi bi-zoom-in me-1"></i>Ampliar';
        });
    }
</script>
@endpush
