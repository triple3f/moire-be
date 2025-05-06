<?php

use App\Helpers\AuthHelper;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Helpers\ResponseHelper;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\JWTException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // 
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (\Throwable $e) {
            $status = 500;
            $message = 'Server Error';
            $auth = AuthHelper::requireAuth();
            // Handle JWT Exceptions
            if ($e instanceof TokenExpiredException) {
                $status = 401;
                $message = 'Token telah kadaluarsa';
            } elseif ($auth == '') {
                $status = 401;
                $message = 'Token telah kadaluarsa';
            } elseif ($e instanceof TokenInvalidException) {
                $status = 401;
                $message = 'Token tidak valid';
            } elseif ($e instanceof JWTException) {
                $status = 401;
                $message = 'Token tidak ditemukan';
            } elseif ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpException) {
                $status = $e->getStatusCode();
                $message = $e->getMessage() ?: 'HTTP Error';
            }

            if (config('app.debug')) {
                $message = $e->getMessage();
            }

            return ResponseHelper::jsonResponse($status, $message);
        });
    })->create();
