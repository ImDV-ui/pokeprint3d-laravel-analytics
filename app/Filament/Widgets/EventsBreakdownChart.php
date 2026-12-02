<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use Filament\Widgets\ChartWidget;

class EventsBreakdownChart extends ChartWidget
{
    protected static ?int $sort = 4;

    protected ?string $heading = 'Distribución de Eventos por Categoría';

    protected function getData(): array
    {
        $rows = Analytic::selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->pluck('total', 'category');

        return [
            'datasets' => [
                [
                    'data' => $rows->values()->all(),
                    'backgroundColor' => [
                        '#06b6d4',
                        '#6366f1',
                        '#f59e0b',
                        '#10b981',
                        '#ec4899',
                        '#8b5cf6',
                        '#64748b',
                    ],
                ],
            ],
            'labels' => $rows->keys()->map(fn ($c) => ucfirst((string) $c))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
