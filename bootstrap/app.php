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
            'role' => \App\Http\Middleware\EnsureUserHasRole::class,
            'school.active' => \App\Http\Middleware\EnsureSchoolIsActive::class,
            'package' => \App\Http\Middleware\EnsurePackageAllowsFeature::class,
            'super-admin-auth' => \App\Http\Middleware\AuthenticateSuperAdmin::class,
            'super-admin-only' => \App\Http\Middleware\SuperAdminOnly::class,
            'school-admin-only' => \App\Http\Middleware\SchoolAdminOnly::class,
            'school.context' => \App\Http\Middleware\SchoolContext::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
