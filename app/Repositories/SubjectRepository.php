<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Abstracts\AbstractRepository;
use App\Models\Subject;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class SubjectRepository extends AbstractRepository
{
    public function __construct(Subject $model)
    {
        parent::__construct($model);
    }

    public function paginateByUser(int $userId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->newQuery()
            ->where('user_id', $userId)
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function findForUser(int $userId, int $id): ?Subject
    {
        return $this->model->newQuery()
            ->where('user_id', $userId)
            ->find($id);
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function createForUser(int $userId, array $attributes): Subject
    {
        /** @var Subject $subject */
        $subject = $this->model->newQuery()->create([
            ...$attributes,
            'user_id' => $userId,
        ]);

        return $subject;
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function updateForUser(int $userId, int $id, array $attributes): ?Subject
    {
        $subject = $this->findForUser($userId, $id);

        if ($subject === null) {
            return null;
        }

        $subject->update($attributes);

        return $subject->refresh();
    }

    public function deleteForUser(int $userId, int $id): bool
    {
        $subject = $this->findForUser($userId, $id);

        if ($subject === null) {
            return false;
        }

        return (bool) $subject->delete();
    }

    public function countByUser(int $userId): int
    {
        return $this->model->newQuery()->where('user_id', $userId)->count();
    }
}
