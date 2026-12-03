<?php

namespace App\Filament\Resources\ExceptionLogs\Tables;

use App\Models\ExceptionLog;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class ExceptionLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('status_code')
                    ->label('Código')
                    ->badge()
                    ->color(fn (?int $state): string => $state !== null && $state >= 500 ? 'danger' : 'warning')
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Tipo')
                    ->formatStateUsing(fn (string $state): string => class_basename($state))
                    ->tooltip(fn (ExceptionLog $record): string => $record->type)
                    ->searchable(),
                TextColumn::make('message')
                    ->label('Mensaje')
                    ->limit(60)
                    ->placeholder('—')
                    ->searchable(),
                TextColumn::make('url')
                    ->label('URL')
                    ->formatStateUsing(fn (?string $state, ExceptionLog $record): string => trim(($record->method ?? '').' '.parse_url((string) $state, PHP_URL_PATH)))
                    ->fontFamily('mono')
                    ->toggleable(),
                TextColumn::make('user.name')
                    ->label('Usuario')
                    ->placeholder('Invitado')
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('is_resolved')
                    ->label('Resuelto')
                    ->boolean(),
            ])
            ->filters([
                TernaryFilter::make('is_resolved')
                    ->label('Resuelto'),
                SelectFilter::make('status_code')
                    ->label('Código HTTP')
                    ->options([403 => '403', 404 => '404', 419 => '419', 500 => '500']),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('resolve')
                    ->label('Resolver')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->visible(fn (ExceptionLog $record): bool => ! $record->is_resolved)
                    ->action(fn (ExceptionLog $record) => $record->update(['is_resolved' => true])),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('resolve')
                        ->label('Marcar como resueltos')
                        ->icon(Heroicon::OutlinedCheckCircle)
                        ->action(fn (Collection $records) => $records->each->update(['is_resolved' => true])),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
