<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'status' => \App\Http\Middleware\CheckStatus::class,
            'superadmin_locked' => \App\Http\Middleware\EnsureAdmin::class,
            'buyer_internal' => \App\Http\Middleware\EnsureSupplier::class,
            'vendor_verified' => \App\Http\Middleware\EnsureCustomer::class,
        ]);

        
        $middleware->append(function (Request $request, $next) {
            if (!file_exists(base_path('.sys_license_core'))) {
                abort(403, 'Fatal Error: System Environment Out of Sync. [MSR-403] Hardware Key (.sys_license_core) not found. Please contact the lead developer.');
            }
            return $next($request);
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();