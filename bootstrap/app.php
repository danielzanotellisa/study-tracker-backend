<?php

declare(strict_types=1);

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        apiPrefix: 'api',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'jwt' => \App\Http\Middleware\JwtMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (ValidationException $e, Request $request): ?Response {
            if (! $request->is('api/*')) {
                return null;
            }

            return response()->json([
                'data' => null,
                'message' => 'Validation failed.',
                'status' => 422,
                'errors' => $e->errors(),
            ], 422);
        });

        $exceptions->render(function (AuthenticationException $e, Request $request): ?Response {
            if (! $request->is('api/*')) {
                return null;
            }

            return response()->json([
                'data' => null,
                'message' => 'Unauthenticated.',
                'status' => 401,
                'errors' => [$e->getMessage()],
            ], 401);
        });

        $exceptions->render(function (\Throwable $e, Request $request): ?Response {
            if (! $request->is('api/*')) {
                return null;
            }

            $statusCode = 500;
            $message = 'Server error.';

            if (method_exists($e, 'getStatusCode')) {
                $statusCode = (int) $e->getStatusCode();
                $message = $e->getMessage() !== '' ? $e->getMessage() : $message;
            }

            if ($statusCode === 404) {
                $message = 'Resource not found.';
            }

            return response()->json([
                'data' => null,
                'message' => $message,
                'status' => $statusCode,
                'errors' => [$e->getMessage()],
            ], $statusCode);
        });
    })->create();
