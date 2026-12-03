<?php

namespace App\Support;

use App\Enums\AnalyticEvent;
use App\Models\Analytic;
use Illuminate\Support\Carbon;

/**
 * Calcula el embudo de compra (vista de producto → carrito → pago → compra)
 * contando sesiones distintas en cada paso.
 */
class FunnelReport
{
    /**
     * @return list<array{event: AnalyticEvent, label: string, sessions: int, rate: float, step_rate: float}>
     */
    public static function steps(Carbon $from, ?int $productId = null): array
    {
        $counts = Analytic::query()
            ->where('created_at', '>=', $from)
            ->whereIn('key', array_map(fn (AnalyticEvent $event) => $event->value, AnalyticEvent::purchaseFunnel()))
            ->when($productId, fn ($query) => $query->where('product_id', $productId))
            ->selectRaw('`key`, count(distinct coalesce(session_id, id)) as sessions')
            ->groupBy('key')
            ->pluck('sessions', 'key');

        $steps = [];
        $first = null;
        $previous = null;

        foreach (AnalyticEvent::purchaseFunnel() as $event) {
            $sessions = (int) ($counts[$event->value] ?? 0);
            $first ??= $sessions;

            $steps[] = [
                'event' => $event,
                'label' => $event->label(),
                'sessions' => $sessions,
                'rate' => $first > 0 ? round($sessions / $first * 100, 1) : 0.0,
                'step_rate' => $previous ? round($sessions / $previous * 100, 1) : 100.0,
            ];

            $previous = $sessions;
        }

        return $steps;
    }
}
