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
        // ✅ Register your custom middleware aliases here
        $middleware->alias([
            'enrolled' => \App\Http\Middleware\EnsureEnrolled::class,
            'admin'    => \App\Http\Middleware\AdminMiddleware::class,
            'teacher'  => \App\Http\Middleware\TeacherMiddleware::class,
            'student'  => \App\Http\Middleware\StudentMiddleware::class,
            'force.password.change' => \App\Http\Middleware\ForcePasswordChange::class,

        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
