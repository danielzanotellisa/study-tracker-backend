<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Abstracts\AbstractRepository;
use App\Models\User;

class AuthRepository extends AbstractRepository
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function createUser(array $attributes): User
    {
        /** @var User $user */
        $user = $this->create($attributes);

        return $user;
    }

    public function findByEmail(string $email): ?User
    {
        /** @var ?User $user */
        $user = $this->model->newQuery()->where('email', $email)->first();

        return $user;
    }
}
