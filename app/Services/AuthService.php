<?php

declare(strict_types=1);

namespace App\Services;

use App\Abstracts\AbstractService;
use App\Models\User;
use App\Repositories\AuthRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

final class AuthService extends AbstractService
{
    public function __construct(private readonly AuthRepository $authRepository)
    {
        parent::__construct($authRepository);
    }

    /**
     * @param array<string, mixed> $payload
     * @return array{user: User, token: string}
     */
    public function register(array $payload): array
    {
        $user = $this->authRepository->createUser([
            'name' => (string) $payload['name'],
            'email' => strtolower((string) $payload['email']),
            'password' => Hash::make((string) $payload['password']),
        ]);

        /** @var string $token */
        $token = Auth::guard('api')->login($user);

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    /**
     * @param array<string, mixed> $payload
     * @return array{user: User, token: string}|null
     */
    public function login(array $payload): ?array
    {
        $credentials = [
            'email' => strtolower((string) $payload['email']),
            'password' => (string) $payload['password'],
        ];

        /** @var string|false $token */
        $token = Auth::guard('api')->attempt($credentials);

        if ($token === false) {
            return null;
        }

        /** @var User $user */
        $user = Auth::guard('api')->user();

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    public function refresh(): string
    {
        /** @var string $token */
        $token = Auth::guard('api')->refresh();

        return $token;
    }

    public function logout(): void
    {
        Auth::guard('api')->logout();
    }
}
