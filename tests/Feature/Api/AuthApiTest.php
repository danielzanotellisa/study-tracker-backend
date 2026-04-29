<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_returns_user_and_token(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'Password1',
        ]);

        $response->assertCreated()
            ->assertJsonPath('status', 201)
            ->assertJsonStructure([
                'data' => [
                    'user' => ['id', 'name', 'email'],
                    'token',
                ],
                'message',
                'status',
            ]);
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'john@example.com',
            'password' => bcrypt('Password1'),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'john@example.com',
            'password' => 'wrong-pass',
        ]);

        $response->assertUnauthorized()
            ->assertJsonPath('status', 401)
            ->assertJsonPath('message', 'Invalid credentials.');
    }

    public function test_refresh_and_logout_work_with_valid_token(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('Password1'),
        ]);

        $login = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'Password1',
        ])->assertOk();

        $token = $login->json('data.token');

        $this->postJson('/api/auth/refresh', [], [
            'Authorization' => 'Bearer '.$token,
            'Accept' => 'application/json',
        ])
            ->assertOk()
            ->assertJsonStructure(['data' => ['token']]);

        $this->postJson('/api/auth/logout', [], [
            'Authorization' => 'Bearer '.$token,
            'Accept' => 'application/json',
        ])->assertOk();
    }

    public function test_refresh_requires_token(): void
    {
        $this->postJson('/api/auth/refresh')
            ->assertUnauthorized();
    }
}
