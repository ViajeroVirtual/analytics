<?php

namespace App\Filament\Resources\ExceptionLogs\Pages;

use App\Filament\Resources\ExceptionLogs\ExceptionLogResource;
use App\Models\ExceptionLog;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewExceptionLog extends ViewRecord
{
    protected static string $resource = ExceptionLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('resolve')
                ->label('Marcar como resuelto')
                ->icon(Heroicon::OutlinedCheckCircle)
                ->color('success')
                ->visible(fn (ExceptionLog $record): bool => ! $record->is_resolved)
                ->action(fn (ExceptionLog $record) => $record->update(['is_resolved' => true])),
            DeleteAction::make(),
        ];
    }
}
