<?php

namespace App\Filament\Resources\Analytics\Schemas;

use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AnalyticInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Evento')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('key')->label('Evento')->badge(),
                        TextEntry::make('created_at')->label('Fecha')->dateTime('d/m/Y H:i:s'),
                        TextEntry::make('session_id')->label('Sesión')->fontFamily('mono')->copyable(),
                        TextEntry::make('product.name')->label('Producto')->placeholder('—'),
                        TextEntry::make('user.name')->label('Usuario')->placeholder('Invitado'),
                        TextEntry::make('order.reference')->label('Pedido')->placeholder('—'),
                    ]),
                Section::make('Contexto')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('url')->label('URL')->columnSpanFull(),
                        TextEntry::make('ip_address')->label('IP'),
                        TextEntry::make('user_agent')->label('Navegador'),
                        KeyValueEntry::make('meta')->label('Datos adicionales')->columnSpanFull()
                            ->state(fn ($record): array => collect($record->meta ?? [])->map(fn ($value) => is_array($value) ? implode(', ', $value) : (string) $value)->all()),
                    ]),
            ]);
    }
}
