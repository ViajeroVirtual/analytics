<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Producto')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name')->label('Nombre')->weight('bold'),
                        TextEntry::make('slug')->label('URL')->url(fn ($record): string => route('product', $record), shouldOpenInNewTab: true)->color('primary'),
                        TextEntry::make('category')->label('Categoría')->badge(),
                        TextEntry::make('steel')->label('Acero')->badge()->color('gray'),
                        TextEntry::make('short_description')->label('Descripción corta')->columnSpanFull(),
                        TextEntry::make('description')->label('Descripción')->columnSpanFull(),
                        KeyValueEntry::make('specs')->label('Especificaciones')->columnSpanFull(),
                    ]),
                Section::make('Venta')
                    ->columnSpan(1)
                    ->schema([
                        ImageEntry::make('image')->hiddenLabel()->disk('web')->imageHeight(140),
                        TextEntry::make('price')->label('Precio')->money('EUR')->size('lg')->weight('bold'),
                        TextEntry::make('stock')->label('Stock'),
                        TextEntry::make('tag')->label('Etiqueta')->placeholder('—'),
                        IconEntry::make('is_active')->label('Visible')->boolean(),
                        IconEntry::make('is_featured')->label('Destacado')->boolean(),
                    ]),
            ]);
    }
}
