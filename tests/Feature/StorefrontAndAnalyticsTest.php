<?php

namespace Tests\Feature;

use App\Models\Analytic;
use App\Models\Exception as ExceptionModel;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontAndAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_home_and_catalog_filters_track_analytics(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('PolyForge');

        $this->get('/productos?q=mecha&category=Sci-Fi+%26+Mecha')
            ->assertStatus(200)
            ->assertSee('Titan Vanguard MK-IV Mecha');

        $this->assertDatabaseHas('analytics', ['key' => Analytic::KEY_CATALOG_VIEW]);
        $this->assertDatabaseHas('analytics', ['key' => Analytic::KEY_PRODUCT_SEARCH]);
        $this->assertDatabaseHas('analytics', ['key' => Analytic::KEY_FILTER_APPLIED]);

        // Zero results search tracking
        $this->get('/productos?q=figura_inexistente_xyz_999')->assertStatus(200);
        $this->assertDatabaseHas('analytics', ['key' => Analytic::KEY_SEARCH_ZERO_RESULTS]);
    }

    public function test_user_lifecycle_register_update_delete(): void
    {
        $this->post('/registro', [
            'name' => 'Test Collector',
            'email' => 'collector@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'city' => 'Madrid',
        ])->assertRedirect(route('products.index'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('analytics', ['key' => Analytic::KEY_USER_REGISTERED]);

        $this->put('/perfil', [
            'name' => 'Collector Updated',
            'email' => 'collector@example.com',
            'city' => 'Barcelona',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', ['email' => 'collector@example.com', 'name' => 'Collector Updated']);
        $this->assertDatabaseHas('analytics', ['key' => Analytic::KEY_USER_PROFILE_UPDATED]);

        $this->delete('/perfil', [
            'current_password' => 'secret123',
        ])->assertRedirect(route('home'));

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'collector@example.com']);
        $this->assertDatabaseHas('analytics', ['key' => Analytic::KEY_USER_ACCOUNT_DELETED]);
    }

    public function test_full_product_funnel_to_order_purchase(): void
    {
        $user = User::where('email', 'cliente@polyforge3d.com')->firstOrFail();
        $product = Product::where('slug', 'titan-vanguard-mk-iv-mecha')->firstOrFail();
        $initialStock = $product->stock;

        $this->actingAs($user);

        // 1. View product
        $this->get(route('products.show', ['product' => $product->slug, 'from' => 'catalog_grid']))
            ->assertStatus(200)
            ->assertSee($product->name);

        // 2. Add to cart
        $this->post(route('cart.add', $product->slug), ['quantity' => 1])
            ->assertRedirect();

        // 3. View cart
        $this->get(route('cart.index'))
            ->assertStatus(200)
            ->assertSee($product->name);

        // 4. Checkout page
        $this->get(route('checkout.show'))
            ->assertStatus(200);

        // 5. Place order
        $response = $this->post(route('checkout.store'), [
            'shipping_name' => $user->name,
            'shipping_email' => $user->email,
            'shipping_address' => 'Calle Test 123',
            'shipping_city' => 'Madrid',
            'shipping_postal_code' => '28001',
            'payment_method' => 'card',
        ]);

        $order = Order::latest('id')->first();
        $response->assertRedirect(route('orders.show', $order));

        $this->assertEquals($initialStock - 1, $product->fresh()->stock);
        $this->assertDatabaseHas('analytics', ['key' => Analytic::KEY_PRODUCT_VIEW, 'product_id' => $product->id]);
        $this->assertDatabaseHas('analytics', ['key' => Analytic::KEY_CART_ADD, 'product_id' => $product->id]);
        $this->assertDatabaseHas('analytics', ['key' => Analytic::KEY_CHECKOUT_START]);
        $this->assertDatabaseHas('analytics', ['key' => Analytic::KEY_ORDER_COMPLETED, 'order_id' => $order->id]);
        $this->assertDatabaseHas('analytics', ['key' => Analytic::KEY_PRODUCT_PURCHASED, 'order_id' => $order->id, 'product_id' => $product->id]);
    }

    public function test_client_side_analytics_endpoint_and_exception_logging(): void
    {
        $product = Product::firstOrFail();

        $this->postJson(route('analytics.track'), [
            'key' => Analytic::KEY_UI_CLICK,
            'product_id' => $product->id,
            'metadata' => ['element' => 'cta_add_cart', 'x_pct' => 50, 'y_pct' => 40],
        ])->assertStatus(200)->assertJson(['ok' => true]);

        $this->assertDatabaseHas('analytics', [
            'key' => Analytic::KEY_UI_CLICK,
            'product_id' => $product->id,
        ]);

        // Test exception model logging
        $beforeCount = ExceptionModel::count();
        $this->get(route('demo.exception'))->assertStatus(500);
        $this->assertGreaterThan($beforeCount, ExceptionModel::count());
    }

    public function test_filament_admin_panel_access_control_and_dashboard(): void
    {
        $admin = User::where('email', 'admin@polyforge3d.com')->firstOrFail();
        $customer = User::where('email', 'cliente@polyforge3d.com')->firstOrFail();

        $this->actingAs($customer)->get('/admin')->assertStatus(403);
        $this->actingAs($admin)->get('/admin')->assertStatus(200)->assertSee('PolyForge 3D');
        $this->actingAs($admin)->get('/admin/analytics')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/exceptions')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/products')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/orders')->assertStatus(200);
    }
}
