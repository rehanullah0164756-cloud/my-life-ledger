<?php

use App\Http\Middleware\SetLocale;
use App\Http\Middleware\EnsureUserOwnsResource;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Global middleware
        $middleware->web(append: [
            SetLocale::class,
        ]);

        // Named middleware aliases
        $middleware->alias([
            'owns.resource' => EnsureUserOwnsResource::class,
        ]);

        // Throttle API requests
        $middleware->throttleApi();
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Handle 404 with a nice page
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(['message' => 'Resource not found.'], 404);
            }
        });
    })
    ->create();
