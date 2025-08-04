<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Jika ingin menjadikan middleware global, bisa pakai:
        // $middleware->append(\App\Http\Middleware\UserAkses::class);

        // Ini untuk middleware berbasis route (yang kamu butuhkan)
        $middleware->alias([
            'UserAkses' => \App\Http\Middleware\UserAkses::class,
            'admin_or_superadmin' => \App\Http\Middleware\AdminOrSuperAdmin::class,
            'checkRole' => \App\Http\Middleware\CheckRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
