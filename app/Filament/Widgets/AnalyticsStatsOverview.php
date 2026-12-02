<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use App\Models\Cart;
use App\Models\Exception as ExceptionModel;
use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AnalyticsStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalRevenue = (float) Order::where('status', '!=', 'cancelled')->sum('total');
        $ordersCount = Order::where('status', '!=', 'cancelled')->count();
        $aov = $ordersCount > 0 ? $totalRevenue / $ordersCount : 0;

        $uniqueSessions = Analytic::whereNotNull('session_id')->distinct('session_id')->count('session_id');
        $productViews = Analytic::where('key', Analytic::KEY_PRODUCT_VIEW)->count();
        $productsPurchased = Analytic::where('key', Analytic::KEY_PRODUCT_PURCHASED)->count();
        $conversionRate = $productViews > 0 ? round(($productsPurchased / $productViews) * 100, 1) : 0;

        $totalClicks = Analytic::whereIn('key', [
            Analytic::KEY_UI_CLICK,
            Analytic::KEY_PRODUCT_CLICK,
            Analytic::KEY_PRODUCT_SPEC_CLICK,
            Analytic::KEY_CATEGORY_CLICK,
        ])->count();
        $rageClicks = Analytic::where('key', Analytic::KEY_RAGE_CLICK)->count();

        $abandonedCarts = Cart::whereIn('status', ['active', 'abandoned'])
            ->whereHas('items')
            ->count();

        $zeroResultSearches = Analytic::where('key', Analytic::KEY_SEARCH_ZERO_RESULTS)->count();
        $unresolvedExceptions = ExceptionModel::where('is_resolved', false)->count();
        $totalEvents = Analytic::count();

        return [
            Stat::make('Ingresos Totales', number_format($totalRevenue, 2, ',', '.').' €')
                ->description("Ticket medio (AOV): ".number_format($aov, 2, ',', '.')." € · {$ordersCount} pedidos")
                ->color('success')
                ->chart([180, 290, 240, 410, 380, 520, 610]),

            Stat::make('Conversión Producto → Compra', "{$conversionRate}%")
                ->description("{$productsPurchased} compras sobre {$productViews} vistas de ficha")
                ->color($conversionRate >= 5 ? 'success' : 'warning')
                ->chart([4, 6, 5, 8, 9, 11, 12]),

            Stat::make('Sesiones Únicas', number_format($uniqueSessions))
                ->description(number_format($totalEvents).' eventos analíticos totales')
                ->color('primary')
                ->chart([12, 18, 15, 22, 26, 24, 30]),

            Stat::make('Clics Registrados', number_format($totalClicks))
                ->description("{$rageClicks} rage clicks detectados en UI")
                ->color('info')
                ->chart([40, 52, 48, 66, 70, 82, 95]),

            Stat::make('Carritos Activos / Abandonados', (string) $abandonedCarts)
                ->description('Oportunidad de recuperación')
                ->color('warning'),

            Stat::make('Búsquedas Sin Resultados', (string) $zeroResultSearches)
                ->description('Demanda de figuras no cubiertas')
                ->color('info'),

            Stat::make('Excepciones Sin Resolver', (string) $unresolvedExceptions)
                ->description(ExceptionModel::count().' errores históricos registrados')
                ->color($unresolvedExceptions > 0 ? 'danger' : 'success'),
        ];
    }
}
