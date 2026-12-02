# PokéPrint 3D — Tienda de Figuras 3D de Pokémon con Analítica Avanzada & Filament

Tienda online completa construida en **Laravel 13** + **Filament 5** para figuras coleccionables impresas en 3D (Resina 8K, Resina Translúcida LED, PLA+ Silk), diseñada con un sistema integral de **analíticas paso a paso del embudo de compra**, telemetría de micro-interacciones en cliente y registro automático de excepciones.

## Funcionalidades Implementadas

### 1. Usuarios (`User` — `UserController`)
- Registro de cuenta (`/registro`) con datos de envío.
- Inicio y cierre de sesión (`/login`, `/logout`).
- Edición completa de perfil y contraseña (`/perfil`).
- Borrado permanente de cuenta con verificación de contraseña actual.
- Control de acceso al panel de administración Filament mediante `FilamentUser` (`is_admin`).

### 2. Productos 3D (`Product` — `ProductController`)
- Catálogo de 12 figuras 3D coleccionables con atributos técnicos: categoría, escala (`1:4` a `1:12` y Bustos), material 3D, acabado, altura en cm, horas de impresión, SKU, stock y descuentos.
- Buscador general (`/productos`) con filtros combinables por texto, categoría, material, escala, acabado, rango de precio, stock y ordenación.
- Vista individual de cada producto (`/productos/{slug}`) con zoom interactivo, pestañas técnicas rastreadas y productos relacionados.

### 3. Carrito (`Cart` & `CartItem` — `CartController`)
- Carrito persistente asociado al usuario autenticado (`/carrito`).
- Añadir productos, modificar cantidades con control de stock, eliminar ítems y barra de progreso hacia envío gratuito (>120 €).
- Seguimiento de estado (`active`, `converted`, `abandoned`) para analítica de carritos abandonados.

### 4. Pedidos y Estado de Envío (`Order` & `OrderItem` — `OrderController`)
- Proceso de checkout (`/checkout`) con dirección de envío, método de pago y actualización automática de stock.
- Historial de pedidos (`/pedidos`) y vista de seguimiento (`/pedidos/{order}`) con barra visual de progreso del estado de envío (`pending`, `preparing`, `in_transit`, `out_for_delivery`, `delivered`) y código de tracking.

### 5. Analíticas Avanzadas (`Analytic` — `AnalyticsService` & `AnalyticController`)
Modelo `Analytic` con registro servidor + cliente (`public/js/analytics-tracker.js`) que captura todo el recorrido de cada producto hasta la compra y más:

- **Embudo completo de producto**: `product_impression` → `product_click` → `product_view` → `product_spec_click` → `product_time_on_page` → `cart_add` → `cart_update_qty` / `cart_remove` → `cart_view` → `checkout_start` → `checkout_step_shipping` → `checkout_step_payment` → `order_completed` → `product_purchased`.
- **Sesiones y Navegación**: `session_start`, `page_view`, `page_exit`, detección automática de dispositivo (`desktop`/`mobile`/`tablet`), navegador y sistema operativo.
- **Búsquedas y Descubrimiento**: `catalog_view`, `product_search`, `search_zero_results` (oportunidades de catálogo), `filter_applied`, `category_click`.
- **Telemetría UX e Interacciones**: `ui_click` (con coordenadas normalizadas X%/Y%), `scroll_depth` (25%, 50%, 75%, 100%) y detección de **`rage_click`** (3+ clics rápidos sobre el mismo elemento).
- **Ciclo de vida de cuenta y pedidos**: `user_registered`, `user_login`, `user_login_failed`, `user_logout`, `user_profile_updated`, `user_account_deleted`, `order_viewed`, `order_status_updated`.

### 6. Registro de Errores (`Exception`)
- Modelo `App\Models\Exception` conectado globalmente en `bootstrap/app.php` (`withExceptions()->reportable(...)`).
- Captura automáticamente clase, mensaje, archivo, línea, stack trace, URL, método HTTP, IP, usuario, sesión y nivel (`warning`, `error`, `critical`), con flujo de marcado como resuelto desde Filament.
- Incluye ruta de demostración `/demo/test-exception` para comprobar el registro al instante.

### 7. Panel de Administración Filament (`/admin`)
- **Dashboard de Analíticas** con 7 widgets interactivos:
  1. `AnalyticsStatsOverview`: Ingresos totales, AOV, tasa de conversión global, sesiones únicas, clics registrados, rage clicks, carritos abandonados, búsquedas sin resultados y excepciones pendientes.
  2. `ProductFunnelChart`: Gráfico de barras del embudo completo de producto hasta compra.
  3. `SalesRevenueChart`: Evolución diaria de ingresos y pedidos (últimos 14 días).
  4. `EventsBreakdownChart`: Distribución de eventos por categoría.
  5. `DeviceAnalyticsChart`: Tráfico de sesiones por dispositivo.
  6. `TopProductsPerformanceWidget`: Tabla de rendimiento por figura 3D (vistas, clics, carrito, compras, conversión %, tiempo medio en ficha e ingresos).
  7. `SearchInsightsWidget`: Últimas búsquedas y términos sin resultados.
- **Recursos CRUD/Exploradores**: `AnalyticResource`, `ExceptionResource` (con badge de errores sin resolver), `ProductResource`, `OrderResource`, `CartResource`, `UserResource`.

## Instalación y Arranque Local

```bash
git clone https://github.com/ImDV-ui/pokeprint3d-laravel-analytics.git
cd pokeprint3d-laravel-analytics
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

## Credenciales de Prueba

- **Panel Filament (`/admin`)**: `admin@poke3d.com` / `password`
- **Cliente Demo (`/login`)**: `cliente@poke3d.com` / `password`
