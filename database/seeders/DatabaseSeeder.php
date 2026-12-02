<?php

namespace Database\Seeders;

use App\Models\Analytic;
use App\Models\Cart;
use App\Models\Exception as ExceptionModel;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users (Admin + Demo Customer + 6 Collectors)
        $admin = User::updateOrCreate(
            ['email' => 'admin@polyforge3d.com'],
            [
                'name' => 'Admin PolyForge',
                'password' => Hash::make('password'),
                'phone' => '+34 600 100 200',
                'address' => 'Calle de la Impresión 3D, 42',
                'city' => 'Madrid',
                'postal_code' => '28013',
                'is_admin' => true,
            ]
        );

        $demoCustomer = User::updateOrCreate(
            ['email' => 'cliente@polyforge3d.com'],
            [
                'name' => 'Lucía Navarro',
                'password' => Hash::make('password'),
                'phone' => '+34 612 345 678',
                'address' => 'Av. Diagonal 415, 3º B',
                'city' => 'Barcelona',
                'postal_code' => '08008',
                'is_admin' => false,
            ]
        );

        $customerData = [
            ['name' => 'Carlos Mendoza', 'email' => 'carlos@example.com', 'city' => 'Valencia', 'postal_code' => '46001'],
            ['name' => 'Elena Morales', 'email' => 'elena@example.com', 'city' => 'Sevilla', 'postal_code' => '41001'],
            ['name' => 'Javier Ruiz', 'email' => 'javier@example.com', 'city' => 'Bilbao', 'postal_code' => '48001'],
            ['name' => 'Sofía Herrera', 'email' => 'sofia@example.com', 'city' => 'Málaga', 'postal_code' => '29001'],
            ['name' => 'Diego Castillo', 'email' => 'diego@example.com', 'city' => 'Zaragoza', 'postal_code' => '50001'],
            ['name' => 'Marta Vega', 'email' => 'marta@example.com', 'city' => 'Madrid', 'postal_code' => '28015'],
        ];

        $customers = collect([$demoCustomer]);
        foreach ($customerData as $idx => $c) {
            $customers->push(User::updateOrCreate(
                ['email' => $c['email']],
                [
                    'name' => $c['name'],
                    'password' => Hash::make('password'),
                    'phone' => '+34 6'.str_pad((string) (20 + $idx), 2, '0', STR_PAD_LEFT).' 555 01'.$idx,
                    'address' => 'Calle Mayor '.(10 + $idx * 7),
                    'city' => $c['city'],
                    'postal_code' => $c['postal_code'],
                    'is_admin' => false,
                ]
            ));
        }

        // 2. 12 Collectible 3D Figures
        $productsData = [
            [
                'name' => 'Titan Vanguard MK-IV Mecha',
                'slug' => 'titan-vanguard-mk-iv-mecha',
                'sku' => 'PF3D-MEC-001',
                'category' => 'Sci-Fi & Mecha',
                'scale' => '1:8',
                'material' => 'Resina 8K Ultra HD',
                'finish' => 'Pintada a mano',
                'height_cm' => 31.5,
                'print_hours' => 28,
                'price' => 149.90,
                'original_price' => 179.90,
                'stock' => 9,
                'is_featured' => true,
                'description' => 'Estatua coleccionable de mecha táctico en resina 8K de ultra definición. Incluye base diorama de hangar industrial con rejilla metálica, desgaste realista pintado a aerógrafo y rifle de plasma desmontable.',
                'image_url' => '/images/products/titan-mecha.jpg',
                'tags' => ['mecha', 'sci-fi', 'resina 8k', 'diorama'],
            ],
            [
                'name' => 'Ronin Cibernético Neo-Kyoto',
                'slug' => 'ronin-cibernetico-neo-kyoto',
                'sku' => 'PF3D-ANI-002',
                'category' => 'Anime & Manga',
                'scale' => '1:6',
                'material' => 'Resina Translúcida LED',
                'finish' => 'Pintada a mano',
                'height_cm' => 34.0,
                'print_hours' => 32,
                'price' => 169.00,
                'original_price' => 195.00,
                'stock' => 6,
                'is_featured' => true,
                'description' => 'Samurái futurista con katana energética en resina translúcida cian y visor óptico. Base hexagonal inspirada en los tejados de Neo-Kyoto con detalles de neón.',
                'image_url' => '/images/products/cyberpunk-samurai.svg',
                'tags' => ['cyberpunk', 'samurai', 'anime', 'led'],
            ],
            [
                'name' => 'Dragón de Obsidiana Malakor',
                'slug' => 'dragon-de-obsidiana-malakor',
                'sku' => 'PF3D-FAN-003',
                'category' => 'Fantasía & RPG',
                'scale' => '1:6',
                'material' => 'Resina 8K Ultra HD',
                'finish' => 'Acabado Metálico',
                'height_cm' => 38.0,
                'print_hours' => 42,
                'price' => 219.00,
                'original_price' => 259.00,
                'stock' => 4,
                'is_featured' => true,
                'description' => 'Imponente dragón ancestral posado sobre un risco de cristal volcánico. Escamas esculpidas a nivel micrométrico con lavados metálicos en bronce y ámbar incandescente.',
                'image_url' => '/images/products/obsidian-dragon.svg',
                'tags' => ['dragon', 'fantasia', 'rpg', 'colosal'],
            ],
            [
                'name' => 'Busto Archimago Élfico Aelar',
                'slug' => 'busto-archimago-elfico-aelar',
                'sku' => 'PF3D-BUS-004',
                'category' => 'Bustos & Esculturas',
                'scale' => 'Busto',
                'material' => 'Resina UV Premium',
                'finish' => 'Sin pintar (Kit DIY)',
                'height_cm' => 18.5,
                'print_hours' => 12,
                'price' => 54.90,
                'original_price' => null,
                'stock' => 22,
                'is_featured' => true,
                'description' => 'Busto de competición ideal para pintores de miniaturas. Impreso en resina gris mate de 22 micras, sin marcas de soporte visibles, listo para imprimar y pintar.',
                'image_url' => '/images/products/elven-mage-bust.svg',
                'tags' => ['busto', 'diy', 'pintura', 'elfo'],
            ],
            [
                'name' => 'Valquiria Estelar Nova-7',
                'slug' => 'valquiria-estelar-nova-7',
                'sku' => 'PF3D-GAM-005',
                'category' => 'Videojuegos',
                'scale' => '1:8',
                'material' => 'Resina 8K Ultra HD',
                'finish' => 'Pintada a mano',
                'height_cm' => 27.0,
                'print_hours' => 22,
                'price' => 129.00,
                'original_price' => 145.00,
                'stock' => 11,
                'is_featured' => true,
                'description' => 'Heroína espacial en pose dinámica de combate con alas holográficas desmontables. Acabado satinado en blanco perla y detalles dorados.',
                'image_url' => '/images/products/star-valkyrie.svg',
                'tags' => ['videojuegos', 'sci-fi', 'valquiria'],
            ],
            [
                'name' => 'Caballero del Eclipse — Edición Numerada',
                'slug' => 'caballero-del-eclipse-edicion-numerada',
                'sku' => 'PF3D-LTD-006',
                'category' => 'Edición Limitada',
                'scale' => '1:4',
                'material' => 'Resina 8K Ultra HD',
                'finish' => 'Acabado Metálico',
                'height_cm' => 46.0,
                'print_hours' => 58,
                'price' => 349.00,
                'original_price' => 399.00,
                'stock' => 3,
                'is_featured' => true,
                'description' => 'Pieza de museo limitada a 100 unidades numeradas con certificado de autenticidad. Armadura gótica oscura, capa esculpida al viento y base iluminada por eclipse.',
                'image_url' => '/images/products/eclipse-knight.svg',
                'tags' => ['edicion limitada', 'souls', 'caballero', '1:4'],
            ],
            [
                'name' => 'Cazadora de Sombras Kunoichi',
                'slug' => 'cazadora-de-sombras-kunoichi',
                'sku' => 'PF3D-ANI-007',
                'category' => 'Anime & Manga',
                'scale' => '1:8',
                'material' => 'Resina UV Premium',
                'finish' => 'Pintada a mano',
                'height_cm' => 25.0,
                'print_hours' => 19,
                'price' => 109.90,
                'original_price' => null,
                'stock' => 14,
                'is_featured' => false,
                'description' => 'Figura dinámica de asesina ninja saltando sobre un farol torii tradicional. Incluye efecto de humo en resina semitransparente.',
                'image_url' => '/images/products/shadow-kunoichi.svg',
                'tags' => ['anime', 'ninja', 'japon'],
            ],
            [
                'name' => 'Gólem Rúnico de Cristal',
                'slug' => 'golem-runico-de-cristal',
                'sku' => 'PF3D-FAN-008',
                'category' => 'Fantasía & RPG',
                'scale' => '1:10',
                'material' => 'Resina Translúcida LED',
                'finish' => 'Pintada a mano',
                'height_cm' => 22.0,
                'print_hours' => 16,
                'price' => 89.50,
                'original_price' => 99.50,
                'stock' => 15,
                'is_featured' => false,
                'description' => 'Guardián de piedra antigua con núcleo de cristales arcanos en resina azul translúcida compatible con micro-LED USB-C.',
                'image_url' => '/images/products/runic-golem.svg',
                'tags' => ['golem', 'rpg', 'cristal', 'led'],
            ],
            [
                'name' => 'Piloto Orbital Exo-Suit',
                'slug' => 'piloto-orbital-exo-suit',
                'sku' => 'PF3D-MEC-009',
                'category' => 'Sci-Fi & Mecha',
                'scale' => '1:10',
                'material' => 'PLA+ Silk Metálico',
                'finish' => 'Acabado Metálico',
                'height_cm' => 21.0,
                'print_hours' => 11,
                'price' => 64.00,
                'original_price' => null,
                'stock' => 18,
                'is_featured' => false,
                'description' => 'Traje espacial de exploración profunda con visor espejo y mochila propulsora detallada. Impresión de precisión con acabado seda metálico.',
                'image_url' => '/images/products/orbital-pilot.svg',
                'tags' => ['espacio', 'sci-fi', 'pla+'],
            ],
            [
                'name' => 'Hechicera del Abismo — Kit DIY',
                'slug' => 'hechicera-del-abismo-kit-diy',
                'sku' => 'PF3D-GAM-010',
                'category' => 'Videojuegos',
                'scale' => '1:8',
                'material' => 'Resina UV Premium',
                'finish' => 'Sin pintar (Kit DIY)',
                'height_cm' => 26.5,
                'print_hours' => 17,
                'price' => 59.90,
                'original_price' => 69.90,
                'stock' => 20,
                'is_featured' => false,
                'description' => 'Kit de montaje en 9 piezas encajables con imanes de neodimio incluidos. Ideal para aficionados al modelismo y pintura acrílica.',
                'image_url' => '/images/products/abyss-sorceress.svg',
                'tags' => ['diy', 'kit', 'videojuegos', 'hechicera'],
            ],
            [
                'name' => 'Busto Emperador Romano — Bronce 3D',
                'slug' => 'busto-emperador-romano-bronce-3d',
                'sku' => 'PF3D-BUS-011',
                'category' => 'Bustos & Esculturas',
                'scale' => 'Busto',
                'material' => 'PLA+ Silk Metálico',
                'finish' => 'Efecto Mármol / Bronce',
                'height_cm' => 29.0,
                'print_hours' => 18,
                'price' => 74.90,
                'original_price' => null,
                'stock' => 12,
                'is_featured' => false,
                'description' => 'Escultura clásica escaneada en alta resolución y terminada con pátina de bronce envejecido para escritorio o biblioteca.',
                'image_url' => '/images/products/roman-bust.svg',
                'tags' => ['clasico', 'busto', 'bronce', 'decoracion'],
            ],
            [
                'name' => 'Leviatán Biomecánico — Edición Oro',
                'slug' => 'leviatan-biomecanico-edicion-oro',
                'sku' => 'PF3D-LTD-012',
                'category' => 'Edición Limitada',
                'scale' => '1:6',
                'material' => 'Resina 8K Ultra HD',
                'finish' => 'Acabado Metálico',
                'height_cm' => 36.0,
                'print_hours' => 45,
                'price' => 289.00,
                'original_price' => 320.00,
                'stock' => 2,
                'is_featured' => false,
                'description' => 'Criatura biomecánica de colección con engranajes articulados y acabado negro obsidiana con filigranas doradas.',
                'image_url' => '/images/products/biomech-leviathan.svg',
                'tags' => ['edicion limitada', 'biomecanico', 'coleccion'],
            ],
        ];

        $products = collect();
        foreach ($productsData as $data) {
            $products->push(Product::updateOrCreate(['slug' => $data['slug']], $data));
        }

        // Only seed historical orders/analytics/exceptions if empty (idempotent)
        if (Order::count() > 0) {
            return;
        }

        $devices = [
            ['device_type' => 'desktop', 'browser' => 'Chrome', 'os' => 'Windows'],
            ['device_type' => 'desktop', 'browser' => 'Chrome', 'os' => 'macOS'],
            ['device_type' => 'desktop', 'browser' => 'Firefox', 'os' => 'Windows'],
            ['device_type' => 'desktop', 'browser' => 'Edge', 'os' => 'Windows'],
            ['device_type' => 'mobile', 'browser' => 'Safari', 'os' => 'iOS'],
            ['device_type' => 'mobile', 'browser' => 'Chrome', 'os' => 'Android'],
            ['device_type' => 'tablet', 'browser' => 'Safari', 'os' => 'iOS'],
        ];

        $searchQueries = [
            ['q' => 'mecha', 'results' => 2],
            ['q' => 'dragon', 'results' => 1],
            ['q' => 'resina 8k', 'results' => 5],
            ['q' => 'samurai', 'results' => 1],
            ['q' => 'busto', 'results' => 2],
            ['q' => 'kit diy', 'results' => 2],
            ['q' => 'edicion limitada', 'results' => 2],
            ['q' => 'warhammer', 'results' => 0],
            ['q' => 'naruto 1:4', 'results' => 0],
            ['q' => 'impresora resina', 'results' => 0],
            ['q' => 'elden ring', 'results' => 0],
        ];

        $orderStatuses = [
            ['status' => 'delivered', 'shipping' => 'delivered'],
            ['status' => 'shipped', 'shipping' => 'in_transit'],
            ['status' => 'shipped', 'shipping' => 'out_for_delivery'],
            ['status' => 'painting', 'shipping' => 'preparing'],
            ['status' => 'printing', 'shipping' => 'preparing'],
            ['status' => 'quality_check', 'shipping' => 'preparing'],
            ['status' => 'pending', 'shipping' => 'pending'],
        ];

        // 3. Generate 14 days of realistic funnel sessions, clicks, searches, orders
        $orderCounter = 1001;
        for ($daysAgo = 13; $daysAgo >= 0; $daysAgo--) {
            $baseDay = Carbon::now()->subDays($daysAgo);
            $sessionsToday = rand(7, 14);

            for ($s = 0; $s < $sessionsToday; $s++) {
                $ts = $baseDay->copy()->setTime(rand(8, 23), rand(0, 59), rand(0, 59));
                if ($ts->isFuture()) {
                    $ts = Carbon::now()->subMinutes(rand(5, 120));
                }

                $sessionId = 'sess_'.Str::random(16);
                $device = $devices[array_rand($devices)];
                $user = rand(1, 100) <= 55 ? $customers->random() : null;
                $ip = '185.'.rand(10, 220).'.'.rand(1, 250).'.'.rand(1, 250);

                $baseMeta = [
                    'user_id' => $user?->id,
                    'session_id' => $sessionId,
                    'ip_address' => $ip,
                    'device_type' => $device['device_type'],
                    'browser' => $device['browser'],
                    'os' => $device['os'],
                    'created_at' => $ts,
                    'updated_at' => $ts,
                ];

                // Session start & catalog view
                Analytic::create(array_merge($baseMeta, [
                    'key' => Analytic::KEY_SESSION_START,
                    'category' => 'session',
                    'url' => 'http://127.0.0.1:8000/',
                    'metadata' => ['landing_path' => '/', 'utm_source' => collect(['organic', 'instagram', 'youtube', 'direct'])->random()],
                ]));

                Analytic::create(array_merge($baseMeta, [
                    'key' => Analytic::KEY_CATALOG_VIEW,
                    'category' => 'search',
                    'url' => 'http://127.0.0.1:8000/productos',
                    'created_at' => $ts->copy()->addSeconds(8),
                    'updated_at' => $ts->copy()->addSeconds(8),
                ]));

                // Optional search / filter
                if (rand(1, 100) <= 45) {
                    $sq = $searchQueries[array_rand($searchQueries)];
                    Analytic::create(array_merge($baseMeta, [
                        'key' => $sq['results'] > 0 ? Analytic::KEY_PRODUCT_SEARCH : Analytic::KEY_SEARCH_ZERO_RESULTS,
                        'category' => 'search',
                        'value' => $sq['results'],
                        'url' => 'http://127.0.0.1:8000/productos?q='.urlencode($sq['q']),
                        'metadata' => ['query' => $sq['q'], 'results_count' => $sq['results']],
                        'created_at' => $ts->copy()->addSeconds(15),
                        'updated_at' => $ts->copy()->addSeconds(15),
                    ]));
                }

                if (rand(1, 100) <= 35) {
                    $cat = Product::categories()[array_rand(Product::categories())];
                    Analytic::create(array_merge($baseMeta, [
                        'key' => Analytic::KEY_FILTER_APPLIED,
                        'category' => 'search',
                        'url' => 'http://127.0.0.1:8000/productos?category='.urlencode($cat),
                        'metadata' => ['category' => $cat, 'sort' => collect(['featured', 'price_asc', 'price_desc'])->random()],
                        'created_at' => $ts->copy()->addSeconds(22),
                        'updated_at' => $ts->copy()->addSeconds(22),
                    ]));
                }

                // Product impressions (2-3 products)
                $viewedProducts = $products->random(rand(1, 3));
                foreach ($viewedProducts as $idx => $prod) {
                    Analytic::create(array_merge($baseMeta, [
                        'key' => Analytic::KEY_PRODUCT_IMPRESSION,
                        'category' => 'funnel',
                        'product_id' => $prod->id,
                        'url' => 'http://127.0.0.1:8000/productos',
                        'created_at' => $ts->copy()->addSeconds(25 + $idx),
                        'updated_at' => $ts->copy()->addSeconds(25 + $idx),
                    ]));
                }

                // Pick primary product for deep funnel
                $target = $viewedProducts->first();
                if (rand(1, 100) <= 78) {
                    Analytic::create(array_merge($baseMeta, [
                        'key' => Analytic::KEY_PRODUCT_CLICK,
                        'category' => 'funnel',
                        'product_id' => $target->id,
                        'url' => 'http://127.0.0.1:8000/productos',
                        'metadata' => ['source' => 'catalog_card'],
                        'created_at' => $ts->copy()->addSeconds(32),
                        'updated_at' => $ts->copy()->addSeconds(32),
                    ]));

                    Analytic::create(array_merge($baseMeta, [
                        'key' => Analytic::KEY_PRODUCT_VIEW,
                        'category' => 'funnel',
                        'product_id' => $target->id,
                        'value' => $target->price,
                        'url' => 'http://127.0.0.1:8000/productos/'.$target->slug,
                        'created_at' => $ts->copy()->addSeconds(34),
                        'updated_at' => $ts->copy()->addSeconds(34),
                    ]));

                    // Micro-interactions: scroll depth, time on page, UI clicks, specs
                    Analytic::create(array_merge($baseMeta, [
                        'key' => Analytic::KEY_SCROLL_DEPTH,
                        'category' => 'interaction',
                        'product_id' => $target->id,
                        'value' => collect([25, 50, 75, 100])->random(),
                        'url' => 'http://127.0.0.1:8000/productos/'.$target->slug,
                        'created_at' => $ts->copy()->addSeconds(55),
                        'updated_at' => $ts->copy()->addSeconds(55),
                    ]));

                    Analytic::create(array_merge($baseMeta, [
                        'key' => Analytic::KEY_PRODUCT_TIME_ON_PAGE,
                        'category' => 'interaction',
                        'product_id' => $target->id,
                        'value' => rand(18, 240),
                        'url' => 'http://127.0.0.1:8000/productos/'.$target->slug,
                        'created_at' => $ts->copy()->addSeconds(85),
                        'updated_at' => $ts->copy()->addSeconds(85),
                    ]));

                    if (rand(1, 100) <= 50) {
                        Analytic::create(array_merge($baseMeta, [
                            'key' => Analytic::KEY_PRODUCT_SPEC_CLICK,
                            'category' => 'interaction',
                            'product_id' => $target->id,
                            'url' => 'http://127.0.0.1:8000/productos/'.$target->slug,
                            'metadata' => ['tab' => collect(['specs_3d', 'shipping_info', 'resin_care'])->random()],
                            'created_at' => $ts->copy()->addSeconds(60),
                            'updated_at' => $ts->copy()->addSeconds(60),
                        ]));
                    }

                    if (rand(1, 100) <= 65) {
                        Analytic::create(array_merge($baseMeta, [
                            'key' => Analytic::KEY_UI_CLICK,
                            'category' => 'interaction',
                            'product_id' => $target->id,
                            'url' => 'http://127.0.0.1:8000/productos/'.$target->slug,
                            'metadata' => [
                                'element' => collect(['cta_add_cart', 'gallery_zoom', 'nav_catalog', 'spec_badge'])->random(),
                                'x_pct' => rand(15, 85),
                                'y_pct' => rand(20, 80),
                            ],
                            'created_at' => $ts->copy()->addSeconds(64),
                            'updated_at' => $ts->copy()->addSeconds(64),
                        ]));
                    }

                    // Occasional rage click for UX analytics
                    if (rand(1, 100) <= 5) {
                        Analytic::create(array_merge($baseMeta, [
                            'key' => Analytic::KEY_RAGE_CLICK,
                            'category' => 'interaction',
                            'product_id' => $target->id,
                            'value' => rand(3, 6),
                            'url' => 'http://127.0.0.1:8000/productos/'.$target->slug,
                            'metadata' => ['element' => 'zoom_image_btn', 'clicks_in_1s' => 4],
                            'created_at' => $ts->copy()->addSeconds(68),
                            'updated_at' => $ts->copy()->addSeconds(68),
                        ]));
                    }

                    // Add to cart (~42% of product views)
                    if (rand(1, 100) <= 42) {
                        $qty = rand(1, 100) <= 80 ? 1 : 2;
                        Analytic::create(array_merge($baseMeta, [
                            'key' => Analytic::KEY_CART_ADD,
                            'category' => 'funnel',
                            'product_id' => $target->id,
                            'value' => $target->price * $qty,
                            'url' => 'http://127.0.0.1:8000/carrito',
                            'metadata' => ['quantity' => $qty, 'sku' => $target->sku],
                            'created_at' => $ts->copy()->addSeconds(90),
                            'updated_at' => $ts->copy()->addSeconds(90),
                        ]));

                        // Some remove from cart
                        if (rand(1, 100) <= 18) {
                            Analytic::create(array_merge($baseMeta, [
                                'key' => Analytic::KEY_CART_REMOVE,
                                'category' => 'funnel',
                                'product_id' => $target->id,
                                'value' => $target->price,
                                'url' => 'http://127.0.0.1:8000/carrito',
                                'created_at' => $ts->copy()->addSeconds(110),
                                'updated_at' => $ts->copy()->addSeconds(110),
                            ]));
                            continue;
                        }

                        // Checkout start (~62% of add-to-carts)
                        if (rand(1, 100) <= 62) {
                            Analytic::create(array_merge($baseMeta, [
                                'key' => Analytic::KEY_CHECKOUT_START,
                                'category' => 'funnel',
                                'product_id' => $target->id,
                                'value' => $target->price * $qty,
                                'url' => 'http://127.0.0.1:8000/checkout',
                                'created_at' => $ts->copy()->addSeconds(120),
                                'updated_at' => $ts->copy()->addSeconds(120),
                            ]));

                            // Order completed (~55% of checkouts)
                            if (rand(1, 100) <= 55 && $orderCounter <= 1024) {
                                $buyer = $user ?? $customers->random();
                                $state = $orderStatuses[array_rand($orderStatuses)];
                                $subtotal = (float) ($target->price * $qty);
                                $shippingCost = $subtotal >= 120 ? 0.00 : 7.90;
                                $tax = round($subtotal * 0.21, 2);
                                $total = round($subtotal + $shippingCost, 2);

                                $order = Order::create([
                                    'order_number' => 'PF-2026-'.$orderCounter++,
                                    'user_id' => $buyer->id,
                                    'status' => $state['status'],
                                    'shipping_status' => $state['shipping'],
                                    'tracking_code' => in_array($state['shipping'], ['in_transit', 'out_for_delivery', 'delivered'])
                                        ? 'ES3D'.rand(10000000, 99999999)
                                        : null,
                                    'subtotal' => $subtotal,
                                    'shipping_cost' => $shippingCost,
                                    'tax' => $tax,
                                    'total' => $total,
                                    'shipping_name' => $buyer->name,
                                    'shipping_email' => $buyer->email,
                                    'shipping_phone' => $buyer->phone,
                                    'shipping_address' => $buyer->address ?? 'Calle Gran Vía 25',
                                    'shipping_city' => $buyer->city ?? 'Madrid',
                                    'shipping_postal_code' => $buyer->postal_code ?? '28013',
                                    'payment_method' => collect(['card', 'paypal', 'bizum'])->random(),
                                    'shipped_at' => in_array($state['shipping'], ['in_transit', 'out_for_delivery', 'delivered']) ? $ts->copy()->addHours(18) : null,
                                    'delivered_at' => $state['shipping'] === 'delivered' ? $ts->copy()->addDays(2) : null,
                                    'created_at' => $ts->copy()->addSeconds(180),
                                    'updated_at' => $ts->copy()->addSeconds(180),
                                ]);

                                $order->items()->create([
                                    'product_id' => $target->id,
                                    'product_name' => $target->name,
                                    'product_sku' => $target->sku,
                                    'quantity' => $qty,
                                    'unit_price' => $target->price,
                                    'subtotal' => $subtotal,
                                ]);

                                Analytic::create(array_merge($baseMeta, [
                                    'key' => Analytic::KEY_ORDER_COMPLETED,
                                    'category' => 'revenue',
                                    'user_id' => $buyer->id,
                                    'order_id' => $order->id,
                                    'value' => $total,
                                    'url' => 'http://127.0.0.1:8000/pedidos/'.$order->id,
                                    'metadata' => ['order_number' => $order->order_number, 'items_count' => $qty, 'payment_method' => $order->payment_method],
                                    'created_at' => $ts->copy()->addSeconds(180),
                                    'updated_at' => $ts->copy()->addSeconds(180),
                                ]));

                                Analytic::create(array_merge($baseMeta, [
                                    'key' => Analytic::KEY_PRODUCT_PURCHASED,
                                    'category' => 'funnel',
                                    'user_id' => $buyer->id,
                                    'product_id' => $target->id,
                                    'order_id' => $order->id,
                                    'value' => $subtotal,
                                    'url' => 'http://127.0.0.1:8000/pedidos/'.$order->id,
                                    'metadata' => ['quantity' => $qty, 'order_number' => $order->order_number],
                                    'created_at' => $ts->copy()->addSeconds(181),
                                    'updated_at' => $ts->copy()->addSeconds(181),
                                ]));
                            }
                        }
                    }
                }
            }
        }

        // 4. Seed a few active / abandoned carts
        foreach ($customers->take(3) as $idx => $cust) {
            $cart = Cart::create([
                'user_id' => $cust->id,
                'session_id' => 'cart_sess_'.$idx,
                'status' => $idx === 0 ? 'active' : 'abandoned',
                'last_activity_at' => now()->subHours($idx * 8 + 2),
            ]);

            $p = $products->get($idx + 1);
            $cart->items()->create([
                'product_id' => $p->id,
                'quantity' => 1,
                'unit_price' => $p->price,
            ]);
        }

        // 5. Seed realistic Exception logs
        $exceptions = [
            [
                'exception_class' => 'Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException',
                'message' => 'No query results for model [App\\Models\\Product] figura-inexistente-3d',
                'code' => '404',
                'file' => 'app/Http/Controllers/ProductController.php',
                'line' => 58,
                'trace' => "#0 vendor/laravel/framework/src/Illuminate/Routing/ImplicitRouteBinding.php(45)\n#1 app/Http/Controllers/ProductController.php(58): show()",
                'url' => 'http://127.0.0.1:8000/productos/figura-inexistente-3d',
                'method' => 'GET',
                'ip_address' => '185.44.12.91',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/131.0',
                'user_id' => $demoCustomer->id,
                'level' => 'warning',
                'is_resolved' => true,
                'resolved_at' => now()->subDays(2),
                'created_at' => now()->subDays(3),
            ],
            [
                'exception_class' => 'RuntimeException',
                'message' => 'Timeout al conectar con la pasarela de cálculo de envío urgente (Carrier API 504)',
                'code' => '504',
                'file' => 'app/Http/Controllers/OrderController.php',
                'line' => 92,
                'trace' => "#0 app/Http/Controllers/OrderController.php(92): store()\n#1 vendor/laravel/framework/src/Illuminate/Routing/ControllerDispatcher.php(46)",
                'url' => 'http://127.0.0.1:8000/checkout',
                'method' => 'POST',
                'ip_address' => '185.81.200.14',
                'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) Safari/604.1',
                'user_id' => $customers->get(2)?->id,
                'level' => 'error',
                'is_resolved' => false,
                'resolved_at' => null,
                'created_at' => now()->subHours(14),
            ],
            [
                'exception_class' => 'DomainException',
                'message' => 'Stock insuficiente para SKU PF3D-LTD-012 durante confirmación concurrente de pedido',
                'code' => '409',
                'file' => 'app/Http/Controllers/OrderController.php',
                'line' => 115,
                'trace' => "#0 app/Http/Controllers/OrderController.php(115): store()\n#1 app/Models/Product.php(74)",
                'url' => 'http://127.0.0.1:8000/checkout',
                'method' => 'POST',
                'ip_address' => '83.52.104.22',
                'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 14_6) Chrome/131.0',
                'user_id' => $customers->get(1)?->id,
                'level' => 'critical',
                'is_resolved' => false,
                'resolved_at' => null,
                'created_at' => now()->subHours(5),
            ],
            [
                'exception_class' => 'InvalidArgumentException',
                'message' => 'Parámetro de filtro price_min mayor que price_max en catálogo',
                'code' => '422',
                'file' => 'app/Http/Controllers/ProductController.php',
                'line' => 34,
                'trace' => "#0 app/Http/Controllers/ProductController.php(34): index()",
                'url' => 'http://127.0.0.1:8000/productos?price_min=300&price_max=50',
                'method' => 'GET',
                'ip_address' => '91.117.18.45',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Firefox/132.0',
                'user_id' => null,
                'level' => 'warning',
                'is_resolved' => true,
                'resolved_at' => now()->subDay(),
                'created_at' => now()->subDays(2),
            ],
        ];

        foreach ($exceptions as $ex) {
            ExceptionModel::create($ex);
        }
    }
}
