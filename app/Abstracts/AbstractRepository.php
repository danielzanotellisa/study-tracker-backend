<?php

declare(strict_types=1);

namespace App\Abstracts;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

abstract class AbstractRepository
{
    public function __construct(protected Model $model)
    {
    }

    /**
     * @param array<int, string> $with
     */
    public function all(array $with = []): Collection
    {
        return $this->newQuery($with)->get();
    }

    /**
     * @param array<int, string> $with
     */
    public function find(int $id, array $with = []): ?Model
    {
        return $this->newQuery($with)->find($id);
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function create(array $attributes): Model
    {
        return $this->model->newQuery()->create($attributes);
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function update(Model $model, array $attributes): Model
    {
        $model->update($attributes);

        return $model->refresh();
    }

    public function delete(Model $model): bool
    {
        return (bool) $model->delete();
    }

    /**
     * @param array<int, string> $with
     */
    protected function newQuery(array $with = []): Builder
    {
        return $this->model->newQuery()->with($with);
    }
}
