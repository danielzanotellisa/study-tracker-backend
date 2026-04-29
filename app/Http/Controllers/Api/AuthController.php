<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Abstracts\AbstractController;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;

final class AuthController extends AbstractController
{
    public function __construct(private readonly AuthService $authService)
    {
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $result = $this->authService->register($request->validated());

        return $this->success([
            'user' => UserResource::make($result['user']),
            'token' => $result['token'],
        ], 'User registered.', 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login($request->validated());

        if ($result === null) {
            return $this->error('Invalid credentials.', 401, ['email' => ['Invalid email or password.']]);
        }

        return $this->success([
            'user' => UserResource::make($result['user']),
            'token' => $result['token'],
        ], 'Login success.');
    }

    public function refresh(): JsonResponse
    {
        return $this->success([
            'token' => $this->authService->refresh(),
        ], 'Token refreshed.');
    }

    public function logout(): JsonResponse
    {
        $this->authService->logout();

        return $this->success(null, 'Logged out.');
    }
}
