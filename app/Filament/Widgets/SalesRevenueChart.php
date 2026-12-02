<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class SalesRevenueChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Ventas e Ingresos Diarios (Últimos 14 días)';

    protected function getData(): array
    {
        $labels = [];
        $revenues = [];
        $orderCounts = [];

        for ($i = 13; $i >= 0; $i--) {
            $day = Carbon::now()->subDays($i);
            $labels[] = $day->format('d/m');

            $dayOrders = Order::where('status', '!=', 'cancelled')
                ->whereDate('created_at', $day->toDateString());

            $revenues[] = round((float) (clone $dayOrders)->sum('total'), 2);
            $orderCounts[] = (clone $dayOrders)->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Ingresos (€)',
                    'data' => $revenues,
                    'borderColor' => '#06b6d4',
                    'backgroundColor' => 'rgba(6, 182, 212, 0.15)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
                [
                    'label' => 'Nº Pedidos',
                    'data' => $orderCounts,
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.15)',
                    'tension' => 0.35,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
