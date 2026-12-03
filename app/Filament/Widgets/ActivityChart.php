<?php

namespace App\Filament\Widgets;

use App\Enums\AnalyticEvent;
use App\Models\Analytic;
use Filament\Widgets\ChartWidget;

class ActivityChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Actividad diaria';

    protected ?string $description = 'Vistas de producto, añadidos al carrito y compras por día (últimos 30 días).';

    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $from = now()->subDays(29)->startOfDay();
        $events = [
            AnalyticEvent::ProductView->value => ['label' => 'Vistas de producto', 'color' => '#71717a'],
            AnalyticEvent::CartAdd->value => ['label' => 'Añadidos al carrito', 'color' => '#eab308'],
            AnalyticEvent::OrderPlaced->value => ['label' => 'Compras', 'color' => '#dc2626'],
        ];

        $rows = Analytic::query()
            ->where('created_at', '>=', $from)
            ->whereIn('key', array_keys($events))
            ->selectRaw('`key`, date(created_at) as day, count(*) as total')
            ->groupBy('key', 'day')
            ->get()
            ->groupBy(fn ($row) => $row->getRawOriginal('key'));

        $days = collect(range(0, 29))->map(fn (int $offset) => $from->copy()->addDays($offset));

        $datasets = [];
        foreach ($events as $key => $style) {
            $totals = ($rows[$key] ?? collect())->pluck('total', 'day');
            $datasets[] = [
                'label' => $style['label'],
                'data' => $days->map(fn ($day) => (int) ($totals[$day->toDateString()] ?? 0))->all(),
                'borderColor' => $style['color'],
                'backgroundColor' => $style['color'].'33',
                'fill' => $key === AnalyticEvent::OrderPlaced->value,
                'tension' => 0.35,
                'pointRadius' => 0,
            ];
        }

        return [
            'datasets' => $datasets,
            'labels' => $days->map(fn ($day) => $day->format('d/m'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
