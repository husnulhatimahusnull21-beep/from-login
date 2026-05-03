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
        // --- KODE YANG KAMU MINTA DI SINI ---
        // Mendaftarkan alias 'check.mhs.cookie' agar bisa dikenali di routes/web.php
        $middleware->alias([
            'check.mhs.cookie' => \App\Http\Middleware\CheckMhsCookie::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();