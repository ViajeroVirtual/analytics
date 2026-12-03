<?php

namespace App\Filament\Resources\Analytics\Pages;

use App\Filament\Resources\Analytics\AnalyticResource;
use App\Filament\Widgets\PurchaseFunnelChart;
use Filament\Resources\Pages\ListRecords;

class ListAnalytics extends ListRecords
{
    protected static string $resource = AnalyticResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            PurchaseFunnelChart::class,
        ];
    }
}
