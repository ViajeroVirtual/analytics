<?php

use App\Models\ExceptionLog;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectUsersTo('/');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->report(function (Throwable $exception): void {
            try {
                ExceptionLog::fromThrowable($exception);
            } catch (Throwable) {
                // Si la base de datos falla no podemos registrar el error en ella; queda en el log de Laravel.
            }
        });

        $exceptions->render(function (HttpExceptionInterface $exception, Request $request) {
            if (in_array($exception->getStatusCode(), [403, 404], true) && ! $request->is('admin/*', 'livewire*', 'up')) {
                try {
                    ExceptionLog::fromThrowable($exception);
                } catch (Throwable) {
                    // Ver comentario anterior.
                }
            }

            return null;
        });
    })->create();
