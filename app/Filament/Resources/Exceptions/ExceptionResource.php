<?php

namespace App\Filament\Resources\Exceptions;

use App\Filament\Resources\Exceptions\Pages\ManageExceptions;
use App\Models\Exception as ExceptionModel;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

class ExceptionResource extends Resource
{
    protected static ?string $model = ExceptionModel::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBugAnt;

    protected static ?string $navigationLabel = 'Registro de Errores';

    protected static string|UnitEnum|null $navigationGroup = 'Analítica & Telemetría';

    protected static ?int $navigationSort = 2;

    public static function getNavigationBadge(): ?string
    {
        $count = ExceptionModel::where('is_resolved', false)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'danger';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('exception_class')->label('Clase')->columnSpanFull()->disabled(),
                Textarea::make('message')->label('Mensaje')->rows(3)->columnSpanFull()->disabled(),
                TextInput::make('level')->label('Nivel')->disabled(),
                TextInput::make('code')->label('Código')->disabled(),
                TextInput::make('method')->label('Método HTTP')->disabled(),
                TextInput::make('ip_address')->label('IP')->disabled(),
                TextInput::make('url')->label('URL')->columnSpanFull()->disabled(),
                TextInput::make('file')->label('Archivo')->columnSpanFull()->disabled(),
                TextInput::make('line')->label('Línea')->disabled(),
                Toggle::make('is_resolved')->label('Resuelto'),
                Textarea::make('trace')->label('Stack Trace')->rows(8)->columnSpanFull()->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('level')
                    ->label('Nivel')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'critical' => 'danger',
                        'error' => 'warning',
                        default => 'info',
                    })
                    ->sortable(),
                TextColumn::make('exception_class')
                    ->label('Excepción')
                    ->formatStateUsing(fn (string $state) => class_basename($state))
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('message')
                    ->label('Mensaje')
                    ->limit(55)
                    ->searchable(),
                TextColumn::make('method')
                    ->label('HTTP')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('user.name')
                    ->label('Usuario')
                    ->placeholder('Anónimo'),
                IconColumn::make('is_resolved')
                    ->label('Resuelto')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Registrado')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('level')
                    ->label('Nivel')
                    ->options([
                        'critical' => 'Critical',
                        'error' => 'Error',
                        'warning' => 'Warning',
                    ]),
                TernaryFilter::make('is_resolved')
                    ->label('Estado')
                    ->trueLabel('Resueltos')
                    ->falseLabel('Pendientes'),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('resolve')
                    ->label('Marcar resuelto')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->visible(fn (ExceptionModel $record) => ! $record->is_resolved)
                    ->action(fn (ExceptionModel $record) => $record->markResolved()),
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
            'index' => ManageExceptions::route('/'),
        ];
    }
}
