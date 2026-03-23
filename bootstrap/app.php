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
        $middleware->alias([
            'age' => \App\Http\Middleware\CheckAge::class,
        ]);

         // 2. Kalo mau global middleware (jalan di semua route)
    // $middleware->append(\App\Http\Middleware\CheckAge::class);
    
    // 3. Kalo mau grup middleware (buat group tertentu)
    // $middleware->group('web', [
    //     \App\Http\Middleware\EncryptCookies::class,
    //     ...
    // ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
