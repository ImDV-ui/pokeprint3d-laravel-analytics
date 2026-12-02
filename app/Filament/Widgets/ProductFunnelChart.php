<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use Filament\Widgets\ChartWidget;

class ProductFunnelChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Embudo Completo de Producto hasta la Compra';

    protected ?string $description = 'Evolución paso a paso desde impresiones en catálogo hasta compra confirmada';

    protected function getData(): array
    {
        $steps = [
            'Impresiones' => Analytic::where('key', Analytic::KEY_PRODUCT_IMPRESSION)->count(),
            'Clics Producto' => Analytic::where('key', Analytic::KEY_PRODUCT_CLICK)->count(),
            'Vistas Ficha' => Analytic::where('key', Analytic::KEY_PRODUCT_VIEW)->count(),
            'Añadir Carrito' => Analytic::where('key', Analytic::KEY_CART_ADD)->count(),
            'Inicio Checkout' => Analytic::where('key', Analytic::KEY_CHECKOUT_START)->count(),
            'Comprado' => Analytic::where('key', Analytic::KEY_PRODUCT_PURCHASED)->count(),
        ];

        return [
            'datasets' => [
                [
                    'label' => 'Eventos en el embudo',
                    'data' => array_values($steps),
                    'backgroundColor' => [
                        'rgba(6, 182, 212, 0.85)',
                        'rgba(59, 130, 246, 0.85)',
                        'rgba(99, 102, 241, 0.85)',
                        'rgba(168, 85, 247, 0.85)',
                        'rgba(245, 158, 11, 0.85)',
                        'rgba(16, 185, 129, 0.90)',
                    ],
                    'borderRadius' => 6,
                ],
            ],
            'labels' => array_keys($steps),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
