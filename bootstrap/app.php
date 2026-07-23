<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
        $middleware->web(append: [
            \App\Http\Middleware\InstallLockMiddleware::class,
            \App\Http\Middleware\MaintenanceMode::class,
            \App\Http\Middleware\UpdateLastSeen::class,
        ]);
        $middleware->alias([
            'install.lock' => \App\Http\Middleware\InstallLockMiddleware::class, //Controls the flow of requests (redirect users depending on whether the app is installed).
        ]);
    })
    ->withCommands([
        __DIR__.'/..app/Console/Commands',  // 👈 auto-load everything in Commands folder
        // add other command classes here...
    ])
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
