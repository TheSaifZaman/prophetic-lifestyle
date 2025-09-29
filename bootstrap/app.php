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
        then: function () {
            // Load test routes in local environment
            if (app()->environment('local')) {
                if (file_exists($testRoutes = base_path('routes/test.php'))) {
                    Route::middleware('web')->group($testRoutes);
                }
                
                if (file_exists($testApiRoutes = base_path('routes/test-api.php'))) {
                    Route::middleware('api')->group($testApiRoutes);
                }
            }
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->api(\App\Http\Middleware\Cors::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->withProviders([
        App\Providers\PropheticGuidanceServiceProvider::class,
    ])
    ->create();
