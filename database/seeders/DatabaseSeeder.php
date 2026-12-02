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
        User::updateOrCreate(
            ['email' => 'admin@polyforge3d.com'],
            [
                'name' => 'Admin PokéPrint',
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

        // 2. 8 Collectible 3D-Printed Pokémon Figures (AI-generated studio photography)
        $productsData = [
            [
                'name' => 'Charizard 3D — Edición Llama',
                'slug' => 'charizard-3d-edicion-llama',
                'sku' => 'PK3D-FUE-001',
                'category' => 'Fuego',
                'scale' => 'Grande (25 cm)',
                'material' => 'Resina 8K',
                'finish' => 'Pintada a mano',
                'height_cm' => 25.0,
                'print_hours' => 18,
                'price' => 49.90,
                'original_price' => 59.90,
                'stock' => 12,
                'is_featured' => true,
                'description' => 'Figura 3D de Charizard con alas desplegadas y llama esculpida en la cola. Pintada a mano con colores vivos y base redonda minimalista ideal para vitrina.',
                'image_url' => '/images/products/poke-charizard.jpg',
                'tags' => ['charizard', 'fuego', 'kanto', 'pokemon'],
            ],
            [
                'name' => 'Pikachu 3D — Pose Clásica',
                'slug' => 'pikachu-3d-pose-clasica',
                'sku' => 'PK3D-ELE-002',
                'category' => 'Eléctrico',
                'scale' => 'Pequeña (12 cm)',
                'material' => 'Resina 8K',
                'finish' => 'Pintada a mano',
                'height_cm' => 13.5,
                'print_hours' => 8,
                'price' => 24.90,
                'original_price' => 29.90,
                'stock' => 25,
                'is_featured' => true,
                'description' => 'El compañero más querido en versión figura 3D de resina mate. Perfecta para tu escritorio, setup gaming o para regalar.',
                'image_url' => '/images/products/poke-pikachu.jpg',
                'tags' => ['pikachu', 'electrico', 'kanto', 'pokemon'],
            ],
            [
                'name' => 'Gengar 3D — Sombra Nocturna',
                'slug' => 'gengar-3d-sombra-nocturna',
                'sku' => 'PK3D-FAN-003',
                'category' => 'Fantasma',
                'scale' => 'Mediana (18 cm)',
                'material' => 'Resina Translúcida',
                'finish' => 'Pintada a mano',
                'height_cm' => 17.5,
                'print_hours' => 13,
                'price' => 34.90,
                'original_price' => 39.90,
                'stock' => 14,
                'is_featured' => true,
                'description' => 'Figura 3D de Gengar con su clásica sonrisa traviesa sobre una base de niebla morada en resina translúcida.',
                'image_url' => '/images/products/poke-gengar.svg',
                'tags' => ['gengar', 'fantasma', 'morado', 'pokemon'],
            ],
            [
                'name' => 'Squirtle 3D — Escuadrón Agua',
                'slug' => 'squirtle-3d-escuadron-agua',
                'sku' => 'PK3D-AGU-004',
                'category' => 'Agua',
                'scale' => 'Pequeña (12 cm)',
                'material' => 'Resina 8K',
                'finish' => 'Pintada a mano',
                'height_cm' => 14.0,
                'print_hours' => 9,
                'price' => 26.90,
                'original_price' => null,
                'stock' => 19,
                'is_featured' => true,
                'description' => 'Squirtle en pose alegre sobre base con salpicadura de agua. Acabado suave de alta precisión y colores pastel súper limpios.',
                'image_url' => '/images/products/poke-squirtle.svg',
                'tags' => ['squirtle', 'agua', 'inicial', 'pokemon'],
            ],
            [
                'name' => 'Bulbasaur 3D — Jardín Kanto',
                'slug' => 'bulbasaur-3d-jardin-kanto',
                'sku' => 'PK3D-PLA-005',
                'category' => 'Planta',
                'scale' => 'Pequeña (12 cm)',
                'material' => 'PLA+ Mate',
                'finish' => 'Acabado Mate',
                'height_cm' => 12.5,
                'print_hours' => 8,
                'price' => 24.90,
                'original_price' => null,
                'stock' => 21,
                'is_featured' => true,
                'description' => 'Figura 3D de Bulbasaur con acabado mate premium y detalles esculpidos en el bulbo. Ligera, resistente y con base estable.',
                'image_url' => '/images/products/poke-bulbasaur.svg',
                'tags' => ['bulbasaur', 'planta', 'inicial', 'pokemon'],
            ],
            [
                'name' => 'Mewtwo 3D — Aura Psíquica',
                'slug' => 'mewtwo-3d-aura-psiquica',
                'sku' => 'PK3D-LEG-006',
                'category' => 'Legendarios',
                'scale' => 'Grande (25 cm)',
                'material' => 'Resina 8K',
                'finish' => 'Pintada a mano',
                'height_cm' => 26.0,
                'print_hours' => 20,
                'price' => 54.90,
                'original_price' => 64.90,
                'stock' => 7,
                'is_featured' => true,
                'description' => 'Estatua coleccionable de Mewtwo flotando con esfera de energía psíquica. La pieza estrella para cualquier estantería Pokémon.',
                'image_url' => '/images/products/poke-mewtwo.svg',
                'tags' => ['mewtwo', 'legendario', 'psiquico', 'pokemon'],
            ],
            [
                'name' => 'Eevee 3D — Edición Colección',
                'slug' => 'eevee-3d-edicion-coleccion',
                'sku' => 'PK3D-CLA-007',
                'category' => 'Clásicos',
                'scale' => 'Pequeña (12 cm)',
                'material' => 'Resina 8K',
                'finish' => 'Pintada a mano',
                'height_cm' => 13.0,
                'print_hours' => 9,
                'price' => 25.90,
                'original_price' => null,
                'stock' => 18,
                'is_featured' => false,
                'description' => 'Adorable figura 3D de Eevee sentado con pelaje esculpido al detalle. Ideal como regalo o para completar tu equipo.',
                'image_url' => '/images/products/poke-eevee.svg',
                'tags' => ['eevee', 'clasicos', 'cute', 'pokemon'],
            ],
            [
                'name' => 'Snorlax 3D — Siesta Relax',
                'slug' => 'snorlax-3d-siesta-relax',
                'sku' => 'PK3D-CLA-008',
                'category' => 'Clásicos',
                'scale' => 'Mediana (18 cm)',
                'material' => 'PLA+ Mate',
                'finish' => 'Acabado Mate',
                'height_cm' => 16.5,
                'print_hours' => 14,
                'price' => 32.90,
                'original_price' => 37.90,
                'stock' => 15,
                'is_featured' => false,
                'description' => 'Figura 3D de Snorlax echando la siesta en acabado mate súper agradable al tacto. Un clásico imprescindible en cualquier habitación.',
                'image_url' => '/images/products/poke-snorlax.svg',
                'tags' => ['snorlax', 'clasicos', 'relax', 'pokemon'],
            ],
        ];

        $products = collect();
        foreach ($productsData as $data) {
            $products->push(Product::updateOrCreate(['slug' => $data['slug']], $data));
        }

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
            ['q' => 'charizard', 'results' => 1],
            ['q' => 'pikachu', 'results' => 1],
            ['q' => 'gengar', 'results' => 1],
            ['q' => 'squirtle', 'results' => 1],
            ['q' => 'mewtwo', 'results' => 1],
            ['q' => 'resina', 'results' => 6],
            ['q' => 'lucario', 'results' => 0],
            ['q' => 'rayquaza', 'results' => 0],
            ['q' => 'umbreon', 'results' => 0],
            ['q' => 'dragonite', 'results' => 0],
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
            $sessionsToday = rand(7, 13);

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

                Analytic::create(array_merge($baseMeta, [
                    'key' => Analytic::KEY_SESSION_START,
                    'category' => 'session',
                    'url' => 'http://127.0.0.1:8000/',
                    'metadata' => ['landing_path' => '/', 'utm_source' => collect(['organic', 'instagram', 'tiktok', 'direct'])->random()],
                ]));

                Analytic::create(array_merge($baseMeta, [
                    'key' => Analytic::KEY_CATALOG_VIEW,
                    'category' => 'search',
                    'url' => 'http://127.0.0.1:8000/productos',
                    'created_at' => $ts->copy()->addSeconds(8),
                    'updated_at' => $ts->copy()->addSeconds(8),
                ]));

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

                $target = $viewedProducts->first();
                if (rand(1, 100) <= 80) {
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
                        'value' => rand(15, 190),
                        'url' => 'http://127.0.0.1:8000/productos/'.$target->slug,
                        'created_at' => $ts->copy()->addSeconds(85),
                        'updated_at' => $ts->copy()->addSeconds(85),
                    ]));

                    if (rand(1, 100) <= 65) {
                        Analytic::create(array_merge($baseMeta, [
                            'key' => Analytic::KEY_UI_CLICK,
                            'category' => 'interaction',
                            'product_id' => $target->id,
                            'url' => 'http://127.0.0.1:8000/productos/'.$target->slug,
                            'metadata' => [
                                'element' => collect(['product_add_to_cart', 'product_zoom_image', 'nav_catalog', 'category_pill'])->random(),
                                'x_pct' => rand(15, 85),
                                'y_pct' => rand(20, 80),
                            ],
                            'created_at' => $ts->copy()->addSeconds(64),
                            'updated_at' => $ts->copy()->addSeconds(64),
                        ]));
                    }

                    if (rand(1, 100) <= 5) {
                        Analytic::create(array_merge($baseMeta, [
                            'key' => Analytic::KEY_RAGE_CLICK,
                            'category' => 'interaction',
                            'product_id' => $target->id,
                            'value' => rand(3, 5),
                            'url' => 'http://127.0.0.1:8000/productos/'.$target->slug,
                            'metadata' => ['element' => 'zoom_image_btn', 'clicks_in_1s' => 4],
                            'created_at' => $ts->copy()->addSeconds(68),
                            'updated_at' => $ts->copy()->addSeconds(68),
                        ]));
                    }

                    if (rand(1, 100) <= 44) {
                        $qty = rand(1, 100) <= 75 ? 1 : 2;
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

                        if (rand(1, 100) <= 16) {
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

                        if (rand(1, 100) <= 64) {
                            Analytic::create(array_merge($baseMeta, [
                                'key' => Analytic::KEY_CHECKOUT_START,
                                'category' => 'funnel',
                                'product_id' => $target->id,
                                'value' => $target->price * $qty,
                                'url' => 'http://127.0.0.1:8000/checkout',
                                'created_at' => $ts->copy()->addSeconds(120),
                                'updated_at' => $ts->copy()->addSeconds(120),
                            ]));

                            if (rand(1, 100) <= 58 && $orderCounter <= 1024) {
                                $buyer = $user ?? $customers->random();
                                $state = $orderStatuses[array_rand($orderStatuses)];
                                $subtotal = (float) ($target->price * $qty);
                                $shippingCost = $subtotal >= 60 ? 0.00 : 4.90;
                                $tax = round($subtotal * 0.21, 2);
                                $total = round($subtotal + $shippingCost, 2);

                                $order = Order::create([
                                    'order_number' => 'PK-2026-'.$orderCounter++,
                                    'user_id' => $buyer->id,
                                    'status' => $state['status'],
                                    'shipping_status' => $state['shipping'],
                                    'tracking_code' => in_array($state['shipping'], ['in_transit', 'out_for_delivery', 'delivered'])
                                        ? 'PKES'.rand(10000000, 99999999)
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

        // 4. Seed active / abandoned carts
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
                'message' => 'No query results for model [App\\Models\\Product] rayquaza-3d',
                'code' => '404',
                'file' => 'app/Http/Controllers/ProductController.php',
                'line' => 58,
                'trace' => "#0 vendor/laravel/framework/src/Illuminate/Routing/ImplicitRouteBinding.php(45)\n#1 app/Http/Controllers/ProductController.php(58): show()",
                'url' => 'http://127.0.0.1:8000/productos/rayquaza-3d',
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
                'message' => 'Timeout al conectar con la pasarela de envío urgente (Carrier API 504)',
                'code' => '504',
                'file' => 'app/Http/Controllers/OrderController.php',
                'line' => 92,
                'trace' => "#0 app/Http/Controllers/OrderController.php(92): store()",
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
                'message' => 'Stock insuficiente para SKU PK3D-LEG-006 durante confirmación de pedido',
                'code' => '409',
                'file' => 'app/Http/Controllers/OrderController.php',
                'line' => 115,
                'trace' => "#0 app/Http/Controllers/OrderController.php(115): store()",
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
        ];

        foreach ($exceptions as $ex) {
            ExceptionModel::create($ex);
        }
    }
}
