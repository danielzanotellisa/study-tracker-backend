<?php

declare(strict_types=1);

namespace App\Abstracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

abstract class AbstractService
{
    public function __construct(protected AbstractRepository $repository)
    {
    }

    /**
     * @param array<int, string> $with
     */
    public function all(array $with = []): Collection
    {
        return $this->repository->all($with);
    }

    /**
     * @param array<int, string> $with
     */
    public function find(int $id, array $with = []): ?Model
    {
        return $this->repository->find($id, $with);
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function create(array $attributes): Model
    {
        return $this->repository->create($attributes);
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function update(Model $model, array $attributes): Model
    {
        return $this->repository->update($model, $attributes);
    }

    public function delete(Model $model): bool
    {
        return $this->repository->delete($model);
    }
}
