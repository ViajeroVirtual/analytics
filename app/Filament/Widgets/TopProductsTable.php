<?php

namespace App\Filament\Widgets;

use App\Enums\AnalyticEvent;
use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class TopProductsTable extends TableWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Embudo por producto (últimos 30 días)';

    public function table(Table $table): Table
    {
        $from = now()->subDays(30);
        $countFor = fn (AnalyticEvent $event) => fn (Builder $query) => $query->where('key', $event->value)->where('created_at', '>=', $from);

        return $table
            ->query(
                Product::query()->withCount([
                    'analytics as views_count' => $countFor(AnalyticEvent::ProductView),
                    'analytics as cart_adds_count' => $countFor(AnalyticEvent::CartAdd),
                    'analytics as checkouts_count' => $countFor(AnalyticEvent::CheckoutStart),
                    'analytics as purchases_count' => $countFor(AnalyticEvent::OrderPlaced),
                ])
            )
            ->defaultSort('views_count', 'desc')
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5)
            ->recordUrl(fn (Product $record): string => ProductResource::getUrl('view', ['record' => $record]))
            ->columns([
                ImageColumn::make('image')->label('')->disk('web')->imageWidth(56)->imageHeight(40),
                TextColumn::make('name')->label('Producto')->weight('bold')->description(fn (Product $record): string => $record->category),
                TextColumn::make('views_count')->label('Vistas')->sortable()->alignCenter(),
                TextColumn::make('cart_adds_count')->label('Al carrito')->sortable()->alignCenter(),
                TextColumn::make('purchases_count')->label('Compras')->sortable()->alignCenter()->badge()->color('success'),
                TextColumn::make('conversion')
                    ->label('Conversión')
                    ->state(fn (Product $record): string => $record->views_count > 0 ? round($record->purchases_count / $record->views_count * 100, 1).' %' : '—')
                    ->alignCenter(),
            ]);
    }
}
