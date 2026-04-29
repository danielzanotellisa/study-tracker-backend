<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Abstracts\AbstractRepository;
use App\Models\Goal;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GoalRepository extends AbstractRepository
{
    public function __construct(Goal $model)
    {
        parent::__construct($model);
    }

    public function paginateByUser(int $userId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->newQuery()
            ->with('subject')
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    public function findForUser(int $userId, int $id): ?Goal
    {
        return $this->model->newQuery()
            ->with('subject')
            ->where('user_id', $userId)
            ->find($id);
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function createForUser(int $userId, array $attributes): Goal
    {
        /** @var Goal $goal */
        $goal = $this->model->newQuery()->create([
            ...$attributes,
            'user_id' => $userId,
        ]);

        return $goal->load('subject');
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function updateForUser(int $userId, int $id, array $attributes): ?Goal
    {
        $goal = $this->findForUser($userId, $id);

        if ($goal === null) {
            return null;
        }

        $goal->update($attributes);

        return $goal->refresh()->load('subject');
    }

    public function deleteForUser(int $userId, int $id): bool
    {
        $goal = $this->findForUser($userId, $id);

        if ($goal === null) {
            return false;
        }

        return (bool) $goal->delete();
    }

    public function countByUser(int $userId): int
    {
        return $this->model->newQuery()->where('user_id', $userId)->count();
    }

    public function completedCountByUser(int $userId): int
    {
        return $this->model->newQuery()
            ->where('user_id', $userId)
            ->whereNotNull('completed_at')
            ->count();
    }
}
