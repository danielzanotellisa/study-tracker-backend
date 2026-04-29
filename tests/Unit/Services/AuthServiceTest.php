<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Repositories\AuthRepository;
use App\Services\AuthService;
use Illuminate\Support\Facades\Auth;
use Mockery;
use Tests\TestCase;

final class AuthServiceTest extends TestCase
{
    public function test_login_returns_null_when_credentials_invalid(): void
    {
        $repo = Mockery::mock(AuthRepository::class);
        $guard = Mockery::mock();

        Auth::shouldReceive('guard')->with('api')->andReturn($guard);
        $guard->shouldReceive('attempt')->once()->andReturn(false);

        $service = new AuthService($repo);

        $result = $service->login([
            'email' => 'x@example.com',
            'password' => 'bad-pass',
        ]);

        $this->assertNull($result);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
