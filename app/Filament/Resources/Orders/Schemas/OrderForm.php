<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\OrderStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Estado del envío')
                    ->description('Los cambios se muestran al cliente en «Mis pedidos».')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('status')
                            ->label('Estado')
                            ->options(OrderStatus::class)
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Set $set, $state): void {
                                $status = $state instanceof OrderStatus ? $state : OrderStatus::tryFrom((string) $state);

                                if ($status === OrderStatus::Shipped) {
                                    $set('shipped_at', now()->toDateTimeString());
                                }

                                if ($status === OrderStatus::Delivered) {
                                    $set('delivered_at', now()->toDateTimeString());
                                }
                            }),
                        TextInput::make('tracking_number')
                            ->label('Número de seguimiento')
                            ->placeholder('Ej. SEUR-123456789'),
                        DateTimePicker::make('shipped_at')
                            ->label('Fecha de envío'),
                        DateTimePicker::make('delivered_at')
                            ->label('Fecha de entrega'),
                    ]),
                Section::make('Dirección de entrega')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('shipping_name')->label('Destinatario')->required(),
                        TextInput::make('shipping_phone')->label('Teléfono'),
                        TextInput::make('shipping_address')->label('Dirección')->required()->columnSpanFull(),
                        TextInput::make('shipping_city')->label('Ciudad')->required(),
                        TextInput::make('shipping_postal_code')->label('Código postal')->required(),
                    ]),
            ]);
    }
}
