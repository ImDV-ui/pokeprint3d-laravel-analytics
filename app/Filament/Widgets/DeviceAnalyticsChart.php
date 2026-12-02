<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use Filament\Widgets\ChartWidget;

class DeviceAnalyticsChart extends ChartWidget
{
    protected static ?int $sort = 5;

    protected ?string $heading = 'Tráfico por Tipo de Dispositivo';

    protected function getData(): array
    {
        $rows = Analytic::whereNotNull('device_type')
            ->selectRaw('device_type, COUNT(DISTINCT session_id) as total')
            ->groupBy('device_type')
            ->pluck('total', 'device_type');

        return [
            'datasets' => [
                [
                    'data' => $rows->values()->all(),
                    'backgroundColor' => ['#06b6d4', '#8b5cf6', '#f59e0b'],
                ],
            ],
            'labels' => $rows->keys()->map(fn ($d) => ucfirst((string) $d))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
