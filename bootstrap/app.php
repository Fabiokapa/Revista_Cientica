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
        'check.tipo' => \App\Http\Middleware\CheckTipo::class,
        'tipo.admin' => \App\Http\Middleware\TipoAdmin::class,
        'tipo.revisor' => \App\Http\Middleware\TipoRevisor::class,
        'tipo.autor' => \App\Http\Middleware\TipoAutor::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
