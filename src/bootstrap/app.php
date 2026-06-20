<?php

use App\Exceptions\ErrorDtoFactory;
use App\Exceptions\Type\ApiNotFoundError;
use App\Http\Middleware\JwtMiddleware;
use App\Http\Middleware\RLSUserMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            $patternDate = '^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$';
            $patternUUID = '^[0-9a-f]{8}-[0-9a-f]{4}-[0-5][0-9a-f]{3}-[089ab][0-9a-f]{3}-[0-9a-f]{12}$';

            Route::pattern('contract', $patternUUID);
            Route::pattern('supply', $patternUUID);
            Route::pattern('date', $patternDate);
            Route::pattern('startDate', $patternDate);
            Route::pattern('endDate', $patternDate);
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'jwt.verify' => JwtMiddleware::class,
            'RLS'        => RLSUserMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (\Throwable $e) {
            if ($e instanceof NotFoundHttpException) {
                throw new ApiNotFoundError([ErrorDtoFactory::routeNotFound()]);
            }

            $msgError = json_decode($e->getMessage()) ?? $e->getMessage();

            if ($e->getCode() >= 100 && $e->getCode() < 600) {
                return response([
                    'code'    => $e->getCode(),
                    'success' => false,
                    'msg'     => $msgError,
                ], $e->getCode());
            }
        });
    })->create();
