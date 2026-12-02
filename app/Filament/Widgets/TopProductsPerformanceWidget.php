<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use App\Models\Product;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class TopProductsPerformanceWidget extends TableWidget
{
    protected static ?int $sort = 6;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Rendimiento del Embudo por Figura 3D';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Product::query()
                    ->withCount([
                        'analytics as views_count' => fn ($q) => $q->where('key', Analytic::KEY_PRODUCT_VIEW),
                        'analytics as clicks_count' => fn ($q) => $q->where('key', Analytic::KEY_PRODUCT_CLICK),
                        'analytics as cart_adds_count' => fn ($q) => $q->where('key', Analytic::KEY_CART_ADD),
                        'analytics as purchases_count' => fn ($q) => $q->where('key', Analytic::KEY_PRODUCT_PURCHASED),
                    ])
                    ->withAvg(
                        ['analytics as avg_time_sec' => fn ($q) => $q->where('key', Analytic::KEY_PRODUCT_TIME_ON_PAGE)],
                        'value'
                    )
                    ->withSum(
                        ['analytics as revenue_sum' => fn ($q) => $q->where('key', Analytic::KEY_PRODUCT_PURCHASED)],
                        'value'
                    )
                    ->orderByDesc('views_count')
            )
            ->columns([
                TextColumn::make('name')
                    ->label('Figura 3D')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('category')
                    ->label('Categoría')
                    ->badge()
                    ->color('info'),
                TextColumn::make('views_count')
                    ->label('Vistas')
                    ->sortable()
                    ->alignCenter(),
                TextColumn::make('clicks_count')
                    ->label('Clics')
                    ->sortable()
                    ->alignCenter(),
                TextColumn::make('cart_adds_count')
                    ->label('Al Carrito')
                    ->sortable()
                    ->alignCenter(),
                TextColumn::make('purchases_count')
                    ->label('Compras')
                    ->sortable()
                    ->badge()
                    ->color('success')
                    ->alignCenter(),
                TextColumn::make('conversion_pct')
                    ->label('Conv. %')
                    ->state(fn (Product $record): string => $record->views_count > 0
                        ? round(($record->purchases_count / $record->views_count) * 100, 1).'%'
                        : '0%')
                    ->badge()
                    ->color('primary'),
                TextColumn::make('avg_time_sec')
                    ->label('Tiempo medio')
                    ->formatStateUsing(fn ($state) => $state ? round((float) $state).'s' : '—')
                    ->alignCenter(),
                TextColumn::make('revenue_sum')
                    ->label('Ingresos')
                    ->money('EUR')
                    ->sortable(),
            ])
            ->defaultPaginationPageOption(6);
    }
}
