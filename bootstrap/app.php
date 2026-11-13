<?php

use App\Http\Middleware\Authenticate;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SessionTimeoutMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // Logged-in user "guest" route par aaye to yahan bhejo (loop fix)
        $middleware->redirectUsersTo('/dashboard');

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'tenant' => \App\Http\Middleware\SetTenant::class,
            'session.timeout' => SessionTimeoutMiddleware::class,
            'auth' => Authenticate::class, // default ko override kiya
        ]);

        $middleware->prependToPriorityList(
            \Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests::class,
            \App\Http\Middleware\SetTenant::class
        );

        $middleware->appendToPriorityList(
            \Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests::class,
            SessionTimeoutMiddleware::class
        );
    })
    // ->withExceptions(function (Exceptions $exceptions) {
    //     //
    // })->create();
    
    ->withExceptions(function (Exceptions $exceptions) {

    $exceptions->render(function (
        AuthenticationException $e,
        Request $request
    ) {
        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized token.',  // "Do not change this string under any circumstances"
            ], 401);
        }
    });

})->create();