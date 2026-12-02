<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class SearchInsightsWidget extends TableWidget
{
    protected static ?int $sort = 7;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Últimas Búsquedas de Usuarios (incl. Sin Resultados)';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Analytic::query()
                    ->whereIn('key', [Analytic::KEY_PRODUCT_SEARCH, Analytic::KEY_SEARCH_ZERO_RESULTS])
                    ->latest()
            )
            ->columns([
                TextColumn::make('metadata.query')
                    ->label('Término buscado')
                    ->weight('bold'),
                TextColumn::make('key')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => $state === Analytic::KEY_SEARCH_ZERO_RESULTS ? 'Sin resultados' : 'Con resultados')
                    ->color(fn (string $state) => $state === Analytic::KEY_SEARCH_ZERO_RESULTS ? 'danger' : 'success'),
                TextColumn::make('value')
                    ->label('Resultados')
                    ->formatStateUsing(fn ($state) => (int) $state),
                TextColumn::make('device_type')
                    ->label('Dispositivo')
                    ->badge(),
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->since(),
            ])
            ->defaultPaginationPageOption(6);
    }
}
