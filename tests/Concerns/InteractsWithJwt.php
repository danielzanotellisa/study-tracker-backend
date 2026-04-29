<?php

declare(strict_types=1);

namespace Tests\Concerns;

use App\Models\User;

trait InteractsWithJwt
{
    protected function authHeadersFor(?User $user = null): array
    {
        $user ??= User::factory()->create();

        /** @var string $token */
        $token = auth('api')->login($user);

        return [
            'Authorization' => 'Bearer '.$token,
            'Accept' => 'application/json',
        ];
    }
}
