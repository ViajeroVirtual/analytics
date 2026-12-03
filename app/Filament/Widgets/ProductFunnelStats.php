<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Support\FunnelReport;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Embudo de compra de un único producto (se muestra en su ficha del panel).
 */
class ProductFunnelStats extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    public ?Product $record = null;

    protected ?string $heading = 'Recorrido del producto hasta la compra (últimos 90 días)';

    protected function getStats(): array
    {
        if ($this->record === null) {
            return [];
        }

        $colors = ['info', 'warning', 'primary', 'success'];

        return collect(FunnelReport::steps(now()->subDays(90), $this->record->id))
            ->map(fn (array $step, int $index) => Stat::make($step['label'], $step['sessions'])
                ->description($index === 0 ? 'sesiones únicas' : $step['step_rate'].' % del paso anterior')
                ->color($colors[$index]))
            ->all();
    }
}
