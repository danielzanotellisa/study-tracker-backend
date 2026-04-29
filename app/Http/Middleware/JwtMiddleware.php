<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Facades\JWTAuth;

final class JwtMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();

            if ($user === null) {
                return response()->json([
                    'data' => null,
                    'message' => 'Unauthenticated.',
                    'status' => 401,
                    'errors' => ['User not found for token.'],
                ], 401);
            }
        } catch (TokenExpiredException) {
            return response()->json([
                'data' => null,
                'message' => 'Token expired.',
                'status' => 401,
                'errors' => ['Token expired.'],
            ], 401);
        } catch (TokenInvalidException) {
            return response()->json([
                'data' => null,
                'message' => 'Token invalid.',
                'status' => 401,
                'errors' => ['Token invalid.'],
            ], 401);
        } catch (JWTException) {
            return response()->json([
                'data' => null,
                'message' => 'Token missing.',
                'status' => 401,
                'errors' => ['Token not provided.'],
            ], 401);
        }

        return $next($request);
    }
}
