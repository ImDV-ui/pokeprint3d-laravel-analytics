<?php

namespace App\Filament\Resources\Analytics;

use App\Filament\Resources\Analytics\Pages\ManageAnalytics;
use App\Models\Analytic;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class AnalyticResource extends Resource
{
    protected static ?string $model = Analytic::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBarSquare;

    protected static ?string $navigationLabel = 'Analíticas (Eventos)';

    protected static string|UnitEnum|null $navigationGroup = 'Analítica & Telemetría';

    protected static ?int $navigationSort = 1;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('key')->label('Key del Evento')->disabled(),
                TextInput::make('category')->label('Categoría')->disabled(),
                TextInput::make('session_id')->label('Sesión')->disabled(),
                TextInput::make('value')->label('Valor')->disabled(),
                TextInput::make('device_type')->label('Dispositivo')->disabled(),
                TextInput::make('browser')->label('Navegador')->disabled(),
                TextInput::make('os')->label('Sistema Operativo')->disabled(),
                TextInput::make('ip_address')->label('IP')->disabled(),
                TextInput::make('url')->label('URL')->columnSpanFull()->disabled(),
                KeyValue::make('metadata')->label('Metadatos JSON')->columnSpanFull()->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('key')
                    ->label('Evento (Key)')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Analytic::keyLabels()[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        Analytic::KEY_ORDER_COMPLETED, Analytic::KEY_PRODUCT_PURCHASED => 'success',
                        Analytic::KEY_CART_ADD, Analytic::KEY_CHECKOUT_START => 'warning',
                        Analytic::KEY_CART_REMOVE, Analytic::KEY_RAGE_CLICK, Analytic::KEY_SEARCH_ZERO_RESULTS, Analytic::KEY_USER_LOGIN_FAILED => 'danger',
                        default => 'info',
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category')
                    ->label('Categoría')
                    ->badge()
                    ->color('gray')
                    ->sortable(),
                TextColumn::make('product.name')
                    ->label('Figura 3D')
                    ->placeholder('—')
                    ->limit(28)
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label('Usuario')
                    ->placeholder('Invitado')
                    ->searchable(),
                TextColumn::make('value')
                    ->label('Valor')
                    ->placeholder('—')
                    ->sortable(),
                TextColumn::make('device_type')
                    ->label('Dispositivo')
                    ->badge()
                    ->toggleable(),
                TextColumn::make('browser')
                    ->label('Navegador')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('session_id')
                    ->label('Sesión')
                    ->limit(14)
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('key')
                    ->label('Tipo de Evento')
                    ->options(Analytic::keyLabels())
                    ->searchable(),
                SelectFilter::make('category')
                    ->label('Categoría')
                    ->options([
                        'funnel' => 'Embudo de Producto',
                        'revenue' => 'Ingresos / Ventas',
                        'interaction' => 'Interacciones / Clics',
                        'search' => 'Búsquedas y Filtros',
                        'session' => 'Sesiones y Navegación',
                        'auth' => 'Usuarios / Auth',
                        'order' => 'Pedidos',
                    ]),
                SelectFilter::make('device_type')
                    ->label('Dispositivo')
                    ->options([
                        'desktop' => 'Desktop',
                        'mobile' => 'Mobile',
                        'tablet' => 'Tablet',
                    ]),
                SelectFilter::make('product_id')
                    ->label('Figura 3D')
                    ->relationship('product', 'name')
                    ->searchable(),
            ])
            ->recordActions([
                ViewAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageAnalytics::route('/'),
        ];
    }
}
