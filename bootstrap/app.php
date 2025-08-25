<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            // optional aus früherer Phase: einfache Basic-Auth für Merchant-Tests
            'merchant.test' => \App\Http\Middleware\MerchantTestAuth::class,

            // Rollen-Middleware (admin|merchant|customer)
            // Nutzt deine bestehende EnsureRole-Middleware
            // -> Aufruf in Routen: middleware(['role:admin']) / ['role:merchant'] / ['role:customer']
            'role' => \App\Http\Middleware\EnsureRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
