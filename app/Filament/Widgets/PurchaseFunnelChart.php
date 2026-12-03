<?php

namespace App\Filament\Widgets;

use App\Support\FunnelReport;
use Filament\Widgets\ChartWidget;

class PurchaseFunnelChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Embudo de compra';

    protected ?string $description = 'Sesiones que llegan a cada paso, desde ver un producto hasta comprarlo.';

    protected ?string $maxHeight = '300px';

    public ?string $filter = '30';

    protected function getFilters(): ?array
    {
        return [
            '7' => 'Últimos 7 días',
            '30' => 'Últimos 30 días',
            '90' => 'Últimos 90 días',
        ];
    }

    protected function getData(): array
    {
        $steps = FunnelReport::steps(now()->subDays((int) $this->filter)->startOfDay());

        return [
            'datasets' => [
                [
                    'label' => 'Sesiones',
                    'data' => array_column($steps, 'sessions'),
                    'backgroundColor' => ['#3f3f46', '#a16207', '#b91c1c', '#16a34a'],
                    'borderRadius' => 4,
                ],
            ],
            'labels' => array_map(fn (array $step): string => "{$step['label']} ({$step['rate']} %)", $steps),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins' => ['legend' => ['display' => false]],
            'scales' => ['x' => ['beginAtZero' => true]],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
