<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Analytic extends Model
{
    use HasFactory;

    // Session & Navigation
    public const KEY_SESSION_START = 'session_start';
    public const KEY_PAGE_VIEW = 'page_view';
    public const KEY_PAGE_EXIT = 'page_exit';

    // Discovery & Search
    public const KEY_CATALOG_VIEW = 'catalog_view';
    public const KEY_PRODUCT_SEARCH = 'product_search';
    public const KEY_SEARCH_ZERO_RESULTS = 'search_zero_results';
    public const KEY_FILTER_APPLIED = 'filter_applied';
    public const KEY_CATEGORY_CLICK = 'category_click';

    // Full Product Funnel (Step-by-step to Purchase)
    public const KEY_PRODUCT_IMPRESSION = 'product_impression';
    public const KEY_PRODUCT_CLICK = 'product_click';
    public const KEY_PRODUCT_VIEW = 'product_view';
    public const KEY_PRODUCT_SPEC_CLICK = 'product_spec_click';
    public const KEY_PRODUCT_TIME_ON_PAGE = 'product_time_on_page';
    public const KEY_CART_ADD = 'cart_add';
    public const KEY_CART_UPDATE_QTY = 'cart_update_qty';
    public const KEY_CART_REMOVE = 'cart_remove';
    public const KEY_CART_VIEW = 'cart_view';
    public const KEY_CHECKOUT_START = 'checkout_start';
    public const KEY_CHECKOUT_STEP_SHIPPING = 'checkout_step_shipping';
    public const KEY_CHECKOUT_STEP_PAYMENT = 'checkout_step_payment';
    public const KEY_ORDER_COMPLETED = 'order_completed';
    public const KEY_PRODUCT_PURCHASED = 'product_purchased';

    // Micro-interactions & UX Telemetry
    public const KEY_UI_CLICK = 'ui_click';
    public const KEY_SCROLL_DEPTH = 'scroll_depth';
    public const KEY_RAGE_CLICK = 'rage_click';

    // Auth & Account Lifecycle
    public const KEY_USER_REGISTERED = 'user_registered';
    public const KEY_USER_LOGIN = 'user_login';
    public const KEY_USER_LOGIN_FAILED = 'user_login_failed';
    public const KEY_USER_LOGOUT = 'user_logout';
    public const KEY_USER_PROFILE_UPDATED = 'user_profile_updated';
    public const KEY_USER_ACCOUNT_DELETED = 'user_account_deleted';

    // Post-purchase
    public const KEY_ORDER_VIEWED = 'order_viewed';
    public const KEY_ORDER_STATUS_UPDATED = 'order_status_updated';

    protected $fillable = [
        'key',
        'category',
        'user_id',
        'product_id',
        'order_id',
        'session_id',
        'value',
        'url',
        'referrer',
        'ip_address',
        'user_agent',
        'device_type',
        'browser',
        'os',
        'metadata',
        'created_at',
        'updated_at',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'metadata' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public static function keyLabels(): array
    {
        return [
            self::KEY_SESSION_START => 'Inicio de Sesión',
            self::KEY_PAGE_VIEW => 'Vista de Página',
            self::KEY_PAGE_EXIT => 'Salida de Página',
            self::KEY_CATALOG_VIEW => 'Vista de Catálogo',
            self::KEY_PRODUCT_SEARCH => 'Búsqueda de Producto',
            self::KEY_SEARCH_ZERO_RESULTS => 'Búsqueda Sin Resultados',
            self::KEY_FILTER_APPLIED => 'Filtro Aplicado',
            self::KEY_CATEGORY_CLICK => 'Clic en Categoría',
            self::KEY_PRODUCT_IMPRESSION => 'Impresión de Producto',
            self::KEY_PRODUCT_CLICK => 'Clic en Producto',
            self::KEY_PRODUCT_VIEW => 'Vista de Producto',
            self::KEY_PRODUCT_SPEC_CLICK => 'Clic en Especificaciones 3D',
            self::KEY_PRODUCT_TIME_ON_PAGE => 'Tiempo en Ficha (seg)',
            self::KEY_CART_ADD => 'Añadido al Carrito',
            self::KEY_CART_UPDATE_QTY => 'Cantidad Actualizada',
            self::KEY_CART_REMOVE => 'Eliminado del Carrito',
            self::KEY_CART_VIEW => 'Vista de Carrito',
            self::KEY_CHECKOUT_START => 'Inicio de Checkout',
            self::KEY_CHECKOUT_STEP_SHIPPING => 'Paso Envío Checkout',
            self::KEY_CHECKOUT_STEP_PAYMENT => 'Paso Pago Checkout',
            self::KEY_ORDER_COMPLETED => 'Compra Completada',
            self::KEY_PRODUCT_PURCHASED => 'Producto Comprado',
            self::KEY_UI_CLICK => 'Clic en UI',
            self::KEY_SCROLL_DEPTH => 'Profundidad de Scroll',
            self::KEY_RAGE_CLICK => 'Rage Click Detectado',
            self::KEY_USER_REGISTERED => 'Usuario Registrado',
            self::KEY_USER_LOGIN => 'Inicio de Sesión Usuario',
            self::KEY_USER_LOGIN_FAILED => 'Login Fallido',
            self::KEY_USER_LOGOUT => 'Cierre de Sesión',
            self::KEY_USER_PROFILE_UPDATED => 'Perfil Actualizado',
            self::KEY_USER_ACCOUNT_DELETED => 'Cuenta Eliminada',
            self::KEY_ORDER_VIEWED => 'Pedido Consultado',
            self::KEY_ORDER_STATUS_UPDATED => 'Estado de Pedido Actualizado',
        ];
    }
}
