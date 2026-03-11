<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [
            \App\Http\Middleware\HandleInertiaRequests::class,
            \Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets::class,
        ]);
        // $middleware->alias([
        //     'is' => \App\Http\Middleware\AuthorizeType::class,
        //     'check_default_campagne' => \App\Http\Middleware\CheckDefaultCampagne::class,
        //     'check_default_campagne_exists' => \App\Http\Middleware\CheckDefaultCampagneExists::class,
        //     'check_api_auth' => \App\Http\Middleware\CheckApiAuth::class,
        //     'checkPrivilege' => \App\Http\Middleware\CheckPrivilege::class,
        // ]);

        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            'permission.auto' => \App\Http\Middleware\CheckPermissions::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {

        $exceptions->shouldRenderJsonWhen(function (\Illuminate\Http\Request $request, Throwable $e) {
            if ($request->is('api/*')) {
                return true;
            }

            return $request->expectsJson();
        });

    })->create();
