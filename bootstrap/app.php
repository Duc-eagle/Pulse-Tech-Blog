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
    ->withMiddleware(function (Middleware $middleware): void {
<<<<<<< HEAD
        $middleware->alias([
            'authAdmin' => \App\Http\Middleware\CheckAdminLogin::class,
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
=======
        //
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
