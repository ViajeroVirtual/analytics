<?php

namespace App\Filament\Widgets;

use App\Enums\AnalyticEvent;
use App\Enums\OrderStatus;
use App\Models\Analytic;
use App\Models\ExceptionLog;
use App\Models\Order;
use App\Models\User;
use App\Support\FunnelReport;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class StoreStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'Últimos 30 días';

    protected function getStats(): array
    {
        $from = now()->subDays(30)->startOfDay();
        $orders = Order::where('created_at', '>=', $from)->where('status', '!=', OrderStatus::Cancelled);
        $revenue = (float) (clone $orders)->sum('total');
        $ordersCount = (clone $orders)->count();
        $funnel = FunnelReport::steps($from);

        return [
            Stat::make('Ingresos', number_format($revenue, 2, ',', '.').' €')
                ->description($ordersCount.' pedidos · ticket medio '.number_format($ordersCount ? $revenue / $ordersCount : 0, 2, ',', '.').' €')
                ->descriptionIcon(Heroicon::OutlinedBanknotes)
                ->chart($this->dailySeries(Order::query(), $from, 'sum', 'total'))
                ->color('success'),
            Stat::make('Conversión', $funnel[3]['rate'].' %')
                ->description('de las sesiones que ven un producto acaban comprando')
                ->descriptionIcon(Heroicon::OutlinedArrowTrendingUp)
                ->color('primary'),
            Stat::make('Vistas de producto', number_format(Analytic::where('key', AnalyticEvent::ProductView)->where('created_at', '>=', $from)->count(), 0, ',', '.'))
                ->description(number_format(Analytic::where('key', AnalyticEvent::CartAdd)->where('created_at', '>=', $from)->count(), 0, ',', '.').' añadidos al carrito')
                ->descriptionIcon(Heroicon::OutlinedEye)
                ->chart($this->dailySeries(Analytic::where('key', AnalyticEvent::ProductView), $from))
                ->color('info'),
            Stat::make('Clientes nuevos', User::where('created_at', '>=', $from)->count())
                ->description(ExceptionLog::where('is_resolved', false)->count().' errores sin resolver')
                ->descriptionIcon(Heroicon::OutlinedBugAnt)
                ->color(ExceptionLog::where('is_resolved', false)->exists() ? 'danger' : 'gray'),
        ];
    }

    /**
     * @param  Builder<Model>  $query
     * @return list<float>
     */
    private function dailySeries($query, Carbon $from, string $aggregate = 'count', string $column = '*'): array
    {
        $rows = $query->where('created_at', '>=', $from)
            ->selectRaw("date(created_at) as day, {$aggregate}({$column}) as value")
            ->groupBy('day')
            ->pluck('value', 'day');

        $series = [];
        for ($day = $from->copy(); $day->lte(now()); $day->addDay()) {
            $series[] = (float) ($rows[$day->toDateString()] ?? 0);
        }

        return $series;
    }
}
