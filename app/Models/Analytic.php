<?php

namespace App\Models;

use App\Enums\AnalyticEvent;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'key', 'user_id', 'product_id', 'order_id', 'session_id', 'url', 'ip_address', 'user_agent', 'meta',
])]
class Analytic extends Model
{
    public const UPDATED_AT = null;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'key' => AnalyticEvent::class,
            'meta' => 'array',
        ];
    }

    /**
     * Record an analytic event for the current request.
     *
     * @param  array<string, mixed>  $meta
     */
    public static function record(
        AnalyticEvent $event,
        ?Product $product = null,
        ?Order $order = null,
        array $meta = [],
        ?User $user = null,
    ): self {
        $request = request();

        return self::create([
            'key' => $event,
            'user_id' => $user?->id ?? $request->user()?->id,
            'product_id' => $product?->id,
            'order_id' => $order?->id,
            'session_id' => $request->hasSession() ? $request->session()->getId() : null,
            'url' => Str::limit($request->fullUrl(), 2040, ''),
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
            'meta' => $meta === [] ? null : $meta,
        ]);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
