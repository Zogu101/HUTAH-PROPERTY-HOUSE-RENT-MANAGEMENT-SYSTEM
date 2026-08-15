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
        'role' => \App\Http\Middleware\RoleMiddleware::class,
    ]);

    $middleware->validateCsrfTokens(except: [
        'payments/webhook',
    ]);

    /*
    | CHANGE: redirectUsersTo() was wrong — it controls post-login redirect,
    | not the verified middleware behaviour.
    |
    | redirectTo() is the correct method to tell Laravel's built-in
    | 'verified' middleware where to send unverified users.
    | It reads this when the 'verified' middleware blocks a request
    | and needs to know where to redirect the unverified user.
    */
    $middleware->redirectTo(
        guests: '/login',
        users:  '/email/verify/otp'
    );
})
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

    