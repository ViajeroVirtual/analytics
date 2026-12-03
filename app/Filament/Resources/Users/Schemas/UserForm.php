<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Cuenta')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')->label('Nombre')->required()->maxLength(255),
                        TextInput::make('email')->label('Email')->email()->required()->unique(ignoreRecord: true),
                        TextInput::make('password')
                            ->label('Contraseña')
                            ->password()
                            ->revealable()
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->helperText(fn (string $operation): ?string => $operation === 'edit' ? 'Déjala vacía para no cambiarla.' : null)
                            ->minLength(8),
                        Toggle::make('is_admin')
                            ->label('Administrador')
                            ->helperText('Puede acceder a este panel.')
                            ->inline(false),
                    ]),
                Section::make('Datos de envío')
                    ->columns(2)
                    ->schema([
                        TextInput::make('phone')->label('Teléfono')->tel(),
                        TextInput::make('address')->label('Dirección'),
                        TextInput::make('city')->label('Ciudad'),
                        TextInput::make('postal_code')->label('Código postal'),
                    ]),
            ]);
    }
}
