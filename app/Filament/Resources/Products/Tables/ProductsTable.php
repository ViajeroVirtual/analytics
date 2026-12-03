<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                ImageColumn::make('image')
                    ->label('')
                    ->disk('web')
                    ->imageWidth(64)
                    ->imageHeight(48),
                TextColumn::make('name')
                    ->label('Nombre')
                    ->weight('bold')
                    ->description(fn (Product $record): string => $record->category)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('steel')
                    ->label('Acero')
                    ->badge()
                    ->color('gray')
                    ->sortable(),
                TextColumn::make('price')
                    ->label('Precio')
                    ->money('EUR')
                    ->sortable(),
                TextColumn::make('stock')
                    ->label('Stock')
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state === 0 => 'danger',
                        $state <= 10 => 'warning',
                        default => 'success',
                    })
                    ->sortable(),
                TextColumn::make('product_views_count')
                    ->label('Vistas')
                    ->counts(['analytics as product_views_count' => fn ($query) => $query->where('key', 'product.view')])
                    ->sortable(),
                TextColumn::make('purchases_count')
                    ->label('Compras')
                    ->counts(['analytics as purchases_count' => fn ($query) => $query->where('key', 'order.placed')])
                    ->sortable(),
                ToggleColumn::make('is_featured')
                    ->label('Destacado'),
                ToggleColumn::make('is_active')
                    ->label('Visible'),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Categoría')
                    ->options(fn (): array => Product::query()->distinct()->orderBy('category')->pluck('category', 'category')->all()),
                SelectFilter::make('steel')
                    ->label('Acero')
                    ->options(fn (): array => Product::query()->distinct()->orderBy('steel')->pluck('steel', 'steel')->all()),
                TernaryFilter::make('is_active')->label('Visible'),
                TernaryFilter::make('stock')
                    ->label('Stock')
                    ->trueLabel('Con stock')
                    ->falseLabel('Agotados')
                    ->queries(
                        true: fn ($query) => $query->where('stock', '>', 0),
                        false: fn ($query) => $query->where('stock', 0),
                    ),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
