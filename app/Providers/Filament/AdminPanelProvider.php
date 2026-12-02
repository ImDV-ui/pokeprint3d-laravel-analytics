<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\AnalyticsStatsOverview;
use App\Filament\Widgets\DeviceAnalyticsChart;
use App\Filament\Widgets\EventsBreakdownChart;
use App\Filament\Widgets\ProductFunnelChart;
use App\Filament\Widgets\SalesRevenueChart;
use App\Filament\Widgets\SearchInsightsWidget;
use App\Filament\Widgets\TopProductsPerformanceWidget;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('PokéPrint 3D · Admin')
            ->favicon(asset('favicon.svg'))
            ->font('Plus Jakarta Sans')
            ->darkMode(false)
            ->colors([
                'primary' => Color::hex('#e63946'),
                'info' => Color::Blue,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
                'danger' => Color::Rose,
                'gray' => Color::Slate,
            ])
            ->navigationItems([
                NavigationItem::make('Volver a la tienda')
                    ->url('/')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->sort(99),
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString(<<<'HTML'
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&display=swap" rel="stylesheet">
<style>
    body.fi-body {
        background-color: #f6f7fb !important;
        color: #1d2432;
    }
    .fi-topbar {
        background: rgba(255, 255, 255, 0.94) !important;
        backdrop-filter: blur(10px);
        border-bottom: 1px solid #e6eaf2 !important;
    }
    .fi-sidebar {
        background: #ffffff !important;
        border-right: 1px solid #e6eaf2 !important;
    }
    .fi-logo {
        font-family: 'Fredoka', 'Plus Jakarta Sans', sans-serif !important;
        font-weight: 700 !important;
        color: #1d2432 !important;
        display: inline-flex !important;
        align-items: center;
        gap: 0.55rem;
    }
    .fi-logo::before {
        content: '';
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: linear-gradient(180deg, #e63946 0%, #e63946 45%, #1d2432 45%, #1d2432 55%, #ffffff 55%, #ffffff 100%);
        border: 2px solid #1d2432;
        display: inline-block;
        flex-shrink: 0;
        box-shadow: 0 3px 10px rgba(230, 57, 70, 0.22);
    }
    .fi-header-heading, h1, h2, .fi-wi-stats-overview-stat-value {
        font-family: 'Fredoka', 'Plus Jakarta Sans', sans-serif !important;
    }
    .fi-section, .fi-ta-ctn, .fi-wi-stats-overview-stat, .fi-simple-main {
        border-radius: 1.25rem !important;
        border: 1px solid #e6eaf2 !important;
        box-shadow: 0 8px 24px rgba(29, 36, 50, 0.04) !important;
    }
    .fi-sidebar-item-active .fi-sidebar-item-btn {
        background-color: #fff1f2 !important;
        border-radius: 999px !important;
    }
    .fi-btn-primary {
        border-radius: 999px !important;
        font-weight: 600 !important;
    }
</style>
HTML)
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AnalyticsStatsOverview::class,
                ProductFunnelChart::class,
                SalesRevenueChart::class,
                EventsBreakdownChart::class,
                DeviceAnalyticsChart::class,
                TopProductsPerformanceWidget::class,
                SearchInsightsWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
