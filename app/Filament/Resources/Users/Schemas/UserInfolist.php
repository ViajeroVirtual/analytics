<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Cuenta')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name')->label('Nombre'),
                        TextEntry::make('email')->label('Email')->copyable(),
                        TextEntry::make('created_at')->label('Alta')->dateTime('d/m/Y H:i'),
                        IconEntry::make('is_admin')->label('Administrador')->boolean(),
                    ]),
                Section::make('Envío')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('phone')->label('Teléfono')->placeholder('—'),
                        TextEntry::make('address')->label('Dirección')->placeholder('—'),
                        TextEntry::make('city')->label('Ciudad')->placeholder('—'),
                        TextEntry::make('postal_code')->label('Código postal')->placeholder('—'),
                    ]),
            ]);
    }
}
