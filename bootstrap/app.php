<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\CheckAdminRole::class,
        ]);
        
        // Register error handling middleware globally
        $middleware->append(\App\Http\Middleware\ErrorHandlingMiddleware::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Handle exceptions with custom logic
        $exceptions->render(function (Throwable $e) {
            // Log the exception
            try {
                \App\Models\ErrorLog::create([
                    'error_type' => class_basename($e),
                    'message' => $e->getMessage(),
                    'stack_trace' => $e->getTraceAsString(),
                    'context' => [
                        'url' => request()->fullUrl(),
                        'method' => request()->method(),
                        'ip_address' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                        'user_id' => auth()->id(),
                    ],
                    'severity' => 'error',
                    'created_at' => now(),
                ]);
            } catch (Throwable $ex) {
                // Silently fail if logging fails
            }
        });
    })->create();
