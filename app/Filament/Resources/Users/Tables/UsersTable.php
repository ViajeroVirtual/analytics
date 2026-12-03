<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->label('Nombre')->weight('bold')->searchable()->sortable(),
                TextColumn::make('email')->label('Email')->searchable(),
                TextColumn::make('city')->label('Ciudad')->placeholder('—')->toggleable(),
                TextColumn::make('orders_count')->label('Pedidos')->counts('orders')->sortable()->alignCenter(),
                TextColumn::make('orders_sum_total')->label('Gastado')->sum('orders', 'total')->money('EUR')->sortable()->placeholder('0,00 €'),
                IconColumn::make('is_admin')->label('Admin')->boolean(),
                TextColumn::make('created_at')->label('Alta')->date('d/m/Y')->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_admin')->label('Administrador'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ]);
    }
}
