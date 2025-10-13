<?php

use App\Http\Middleware\MasterPasswordCheck;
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
    ->withSchedule(function ($schedule) {
        // Hier kannst du deine geplanten Commands eintragen
        $schedule->command('rooms:reset')->dailyAt('23:00');
    })
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [
            \App\Http\Middleware\HandleInertiaRequests::class,
            \Illuminate\Session\Middleware\StartSession::class,
        ]);
        $middleware->api(append: [
            \App\Http\Middleware\ApiKeyMiddleware::class,
        ]);
        $middleware->alias([
            'master.auth' => MasterPasswordCheck::class, // <-- Ihr Alias
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();
