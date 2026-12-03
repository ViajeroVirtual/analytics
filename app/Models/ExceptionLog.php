<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

/**
 * Registro de errores de la aplicación (el modelo "Exception" del enunciado;
 * se llama ExceptionLog para no chocar con la clase \Exception de PHP).
 */
#[Fillable([
    'type', 'message', 'status_code', 'file', 'line', 'trace', 'method', 'url', 'user_id', 'ip_address', 'is_resolved',
])]
class ExceptionLog extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_resolved' => 'boolean',
        ];
    }

    public static function fromThrowable(Throwable $exception): self
    {
        $request = app()->runningInConsole() && ! app()->runningUnitTests() ? null : request();

        return self::create([
            'type' => $exception::class,
            'message' => Str::limit($exception->getMessage(), 2000),
            'status_code' => $exception instanceof HttpExceptionInterface ? $exception->getStatusCode() : 500,
            'file' => Str::limit(str_replace(base_path().DIRECTORY_SEPARATOR, '', $exception->getFile()), 250),
            'line' => $exception->getLine(),
            'trace' => Str::limit($exception->getTraceAsString(), 20000),
            'method' => $request?->method(),
            'url' => $request ? Str::limit($request->fullUrl(), 2040, '') : null,
            'user_id' => $request?->user()?->id,
            'ip_address' => $request?->ip(),
        ]);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
