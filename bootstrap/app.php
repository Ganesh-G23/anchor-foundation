<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\HandleCors;
use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\AdminAuth;
use App\Http\Middleware\AdminAll;
use App\Http\Middleware\PreventBackHistory;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::prefix('api/v1/admin')->group(base_path('routes/admin_api.php'));
            Route::prefix('api/v1/frontend')->group(base_path('routes/frontend_api.php'));
            Route::middleware('web')->group(base_path('routes/admin_web.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Global Middleware
        $middleware->append(HandleCors::class);

        // Restrict Middleware to API Routes (Optional)
        $middleware->alias([
            'permission' => CheckPermission::class,
            'prevent-back' => PreventBackHistory::class,
            'admin-auth' => AdminAuth::class,
            'admin-all' => AdminAll::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
