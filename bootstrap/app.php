<?php

use App\Http\Middleware\Admin;
use App\Http\Middleware\CompleteSignUpMiddleware;
use App\Http\Middleware\SetLocaleMiddleware;
use App\Http\Middleware\VerifiedPhoneMiddleware;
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
        // apiPrefix: 'api/v1',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->validateCsrfTokens(except: [
            'stripe/*',
        ]);

        // LEGACY
        /*$middleware->preventRequestsDuringMaintenance(except: [
            '/comingsoon',
            '/setLocale',
            'newsletter/subscribe',
            'newsletter/unsubscribe',
            'newsletter/subscription/delete',
            'survey/submit',
        ]);*/

        // LEGAGY
        /*$middleware->group('admin', [
            Admin::class,
        ]);*/
        $middleware->web(append: [
            // SetLocaleMiddleware::class,
            // CompleteSignUpMiddleware::class,
            // VerifiedPhoneMiddleware::class,
        ]);
    })

    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
