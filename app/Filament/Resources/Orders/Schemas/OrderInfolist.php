<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Grid::make(1)
                    ->columnSpan(2)
                    ->schema([
                        Section::make('Productos')
                            ->schema([
                                RepeatableEntry::make('items')
                                    ->hiddenLabel()
                                    ->table([
                                        RepeatableEntry\TableColumn::make('Producto'),
                                        RepeatableEntry\TableColumn::make('Precio'),
                                        RepeatableEntry\TableColumn::make('Cantidad'),
                                        RepeatableEntry\TableColumn::make('Subtotal'),
                                    ])
                                    ->schema([
                                        TextEntry::make('product_name'),
                                        TextEntry::make('unit_price')->money('EUR'),
                                        TextEntry::make('quantity'),
                                        TextEntry::make('subtotal')->money('EUR')->weight('bold'),
                                    ]),
                            ]),
                        Section::make('Importes')
                            ->columns(3)
                            ->schema([
                                TextEntry::make('subtotal')->label('Subtotal')->money('EUR'),
                                TextEntry::make('shipping_cost')->label('Envío')->money('EUR'),
                                TextEntry::make('total')->label('Total')->money('EUR')->weight('bold')->size('lg'),
                            ]),
                    ]),
                Grid::make(1)
                    ->columnSpan(1)
                    ->schema([
                        Section::make('Pedido')
                            ->schema([
                                TextEntry::make('reference')->label('Referencia')->fontFamily('mono')->copyable(),
                                TextEntry::make('status')->label('Estado')->badge(),
                                TextEntry::make('created_at')->label('Fecha')->dateTime('d/m/Y H:i'),
                                TextEntry::make('tracking_number')->label('Seguimiento')->placeholder('Sin asignar'),
                                TextEntry::make('card_last_four')->label('Tarjeta')->formatStateUsing(fn (string $state): string => '•••• '.$state),
                            ]),
                        Section::make('Cliente y envío')
                            ->schema([
                                TextEntry::make('user.name')->label('Cliente')->placeholder('Cuenta eliminada'),
                                TextEntry::make('user.email')->label('Email')->placeholder('—'),
                                TextEntry::make('shipping_address')->label('Dirección')
                                    ->formatStateUsing(fn ($record): string => e($record->shipping_name).'<br>'.e($record->shipping_address).'<br>'.e($record->shipping_postal_code.' '.$record->shipping_city))
                                    ->html(),
                                TextEntry::make('shipping_phone')->label('Teléfono')->placeholder('—'),
                            ]),
                    ]),
            ]);
    }
}
