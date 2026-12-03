<?php

namespace App\Filament\Resources\Analytics\Tables;

use App\Enums\AnalyticEvent;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AnalyticsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
                TextColumn::make('key')
                    ->label('Evento')
                    ->badge()
                    ->description(fn ($record): string => $record->key->value)
                    ->sortable(),
                TextColumn::make('product.name')
                    ->label('Producto')
                    ->placeholder('—')
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label('Usuario')
                    ->placeholder('Invitado')
                    ->searchable(),
                TextColumn::make('order.reference')
                    ->label('Pedido')
                    ->fontFamily('mono')
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('session_id')
                    ->label('Sesión')
                    ->limit(10)
                    ->fontFamily('mono')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('url')
                    ->label('URL')
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('ip_address')
                    ->label('IP')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('key')
                    ->label('Evento')
                    ->options(AnalyticEvent::class)
                    ->multiple(),
                SelectFilter::make('product')
                    ->label('Producto')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload(),
                Filter::make('created_at')
                    ->label('Fechas')
                    ->schema([
                        DatePicker::make('from')->label('Desde'),
                        DatePicker::make('until')->label('Hasta'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['from'] ?? null, fn (Builder $query, $date) => $query->whereDate('created_at', '>=', $date))
                        ->when($data['until'] ?? null, fn (Builder $query, $date) => $query->whereDate('created_at', '<=', $date))),
                Filter::make('guests')
                    ->label('Solo invitados')
                    ->query(fn (Builder $query): Builder => $query->whereNull('user_id'))
                    ->toggle(),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
