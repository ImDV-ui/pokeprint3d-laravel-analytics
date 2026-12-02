<?php

namespace App\Filament\Resources\Orders;

use App\Filament\Resources\Orders\Pages\ManageOrders;
use App\Models\Analytic;
use App\Models\Order;
use App\Services\AnalyticsService;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTruck;

    protected static ?string $navigationLabel = 'Pedidos y Envíos';

    protected static string|UnitEnum|null $navigationGroup = 'Tienda 3D';

    protected static ?int $navigationSort = 2;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('order_number')->label('Nº Pedido')->disabled(),
                TextInput::make('shipping_name')->label('Cliente')->disabled(),
                Select::make('status')
                    ->label('Estado del Taller 3D')
                    ->options(Order::statusLabels())
                    ->required(),
                Select::make('shipping_status')
                    ->label('Estado de Envío')
                    ->options(Order::shippingStatusLabels())
                    ->required(),
                TextInput::make('tracking_code')->label('Código de Seguimiento'),
                TextInput::make('total')->label('Total (€)')->disabled(),
                TextInput::make('shipping_address')->label('Dirección')->disabled()->columnSpanFull(),
                Textarea::make('notes')->label('Notas')->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('order_number')->label('Pedido')->searchable()->weight('bold')->fontFamily('mono'),
                TextColumn::make('shipping_name')->label('Cliente')->searchable(),
                TextColumn::make('items_count')->label('Uds.')->counts('items')->alignCenter(),
                TextColumn::make('status')
                    ->label('Estado Taller')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Order::statusLabels()[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'delivered' => 'success',
                        'shipped' => 'info',
                        'cancelled' => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('shipping_status')
                    ->label('Estado Envío')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Order::shippingStatusLabels()[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'delivered' => 'success',
                        'in_transit', 'out_for_delivery' => 'info',
                        'cancelled' => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('tracking_code')->label('Tracking')->placeholder('—')->fontFamily('mono'),
                TextColumn::make('total')->label('Total')->money('EUR')->sortable(),
                TextColumn::make('created_at')->label('Fecha')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Estado Taller')->options(Order::statusLabels()),
                SelectFilter::make('shipping_status')->label('Estado Envío')->options(Order::shippingStatusLabels()),
            ])
            ->recordActions([
                EditAction::make()
                    ->after(function (Order $record): void {
                        AnalyticsService::track(
                            Analytic::KEY_ORDER_STATUS_UPDATED,
                            'order',
                            [
                                'order_id' => $record->id,
                                'value' => $record->total,
                                'metadata' => [
                                    'status' => $record->status,
                                    'shipping_status' => $record->shipping_status,
                                ],
                            ],
                        );
                    }),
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
            'index' => ManageOrders::route('/'),
        ];
    }
}
