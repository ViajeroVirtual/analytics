<?php

namespace App\Filament\Resources\ExceptionLogs\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ExceptionLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Error')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('type')->label('Tipo')->fontFamily('mono')->columnSpan(2),
                        TextEntry::make('status_code')->label('Código')->badge(),
                        TextEntry::make('message')->label('Mensaje')->columnSpanFull()->placeholder('—'),
                        TextEntry::make('file')->label('Archivo')->fontFamily('mono')->columnSpan(2),
                        TextEntry::make('line')->label('Línea'),
                    ]),
                Section::make('Petición')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('method')->label('Método')->placeholder('—'),
                        TextEntry::make('url')->label('URL')->columnSpan(2)->placeholder('—'),
                        TextEntry::make('user.name')->label('Usuario')->placeholder('Invitado'),
                        TextEntry::make('ip_address')->label('IP')->placeholder('—'),
                        TextEntry::make('created_at')->label('Fecha')->dateTime('d/m/Y H:i:s'),
                        IconEntry::make('is_resolved')->label('Resuelto')->boolean(),
                    ]),
                Section::make('Traza')
                    ->collapsed()
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('trace')->hiddenLabel()->fontFamily('mono')->size('xs')
                            ->formatStateUsing(fn (?string $state): string => nl2br(e((string) $state)))->html(),
                    ]),
            ]);
    }
}
