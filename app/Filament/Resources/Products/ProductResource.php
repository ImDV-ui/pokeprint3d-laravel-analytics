<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\ManageProducts;
use App\Models\Product;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCube;

    protected static ?string $navigationLabel = 'Figuras 3D';

    protected static string|UnitEnum|null $navigationGroup = 'Tienda 3D';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Nombre')->required()->maxLength(255),
                TextInput::make('slug')->label('Slug')->required()->unique(ignoreRecord: true),
                TextInput::make('sku')->label('SKU')->required()->unique(ignoreRecord: true),
                Select::make('category')
                    ->label('Categoría')
                    ->options(array_combine(Product::categories(), Product::categories()))
                    ->required(),
                Select::make('scale')
                    ->label('Escala')
                    ->options(array_combine(Product::scales(), Product::scales()))
                    ->required(),
                Select::make('material')
                    ->label('Material')
                    ->options(array_combine(Product::materials(), Product::materials()))
                    ->required(),
                Select::make('finish')
                    ->label('Acabado')
                    ->options(array_combine(Product::finishes(), Product::finishes()))
                    ->required(),
                TextInput::make('height_cm')->label('Altura (cm)')->numeric()->required(),
                TextInput::make('print_hours')->label('Horas impresión')->numeric()->required(),
                TextInput::make('price')->label('Precio (€)')->numeric()->prefix('€')->required(),
                TextInput::make('original_price')->label('Precio anterior (€)')->numeric()->prefix('€'),
                TextInput::make('stock')->label('Stock')->numeric()->required(),
                TextInput::make('image_url')->label('Ruta Imagen')->required()->columnSpanFull(),
                Textarea::make('description')->label('Descripción')->rows(3)->required()->columnSpanFull(),
                Toggle::make('is_featured')->label('Destacada'),
                Toggle::make('is_active')->label('Activa')->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sku')->label('SKU')->searchable()->fontFamily('mono'),
                TextColumn::make('name')->label('Figura 3D')->searchable()->sortable()->weight('bold'),
                TextColumn::make('category')->label('Categoría')->badge()->color('info'),
                TextColumn::make('scale')->label('Escala')->badge()->color('gray'),
                TextColumn::make('price')->label('Precio')->money('EUR')->sortable(),
                TextColumn::make('stock')
                    ->label('Stock')
                    ->sortable()
                    ->badge()
                    ->color(fn (int $state) => $state <= 3 ? 'danger' : ($state <= 8 ? 'warning' : 'success')),
                IconColumn::make('is_featured')->label('Destacada')->boolean(),
                IconColumn::make('is_active')->label('Activa')->boolean(),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Categoría')
                    ->options(array_combine(Product::categories(), Product::categories())),
                SelectFilter::make('material')
                    ->label('Material')
                    ->options(array_combine(Product::materials(), Product::materials())),
            ])
            ->recordActions([
                EditAction::make(),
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
            'index' => ManageProducts::route('/'),
        ];
    }
}
