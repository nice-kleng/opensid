<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // Load Tenant Routes
            Route::middleware('web')
                ->domain('{tenant}.'.parse_url(env('APP_URL'), PHP_URL_HOST)) // {tenant}.opensid.test
                ->group(base_path('routes/tenant.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'module.access' => \App\Core\Subscription\Middleware\CheckModuleAccess::class,
            'feature.limit' => \App\Core\Subscription\Middleware\CheckFeatureLimit::class,
            'tenant.identify' => \App\Core\Tenant\Middleware\IdentifyTenant::class,
            'tenant.user' => \App\Core\Auth\Middleware\CheckTenantUser::class, // Verifies auth user belongs to tenant
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
