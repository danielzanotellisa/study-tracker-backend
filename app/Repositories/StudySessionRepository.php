<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Abstracts\AbstractRepository;
use App\Models\StudySession;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class StudySessionRepository extends AbstractRepository
{
    public function __construct(StudySession $model)
    {
        parent::__construct($model);
    }

    public function paginateByUser(int $userId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->newQuery()
            ->with('subject')
            ->where('user_id', $userId)
            ->orderByDesc('started_at')
            ->paginate($perPage);
    }

    public function findForUser(int $userId, int $id): ?StudySession
    {
        return $this->model->newQuery()
            ->with('subject')
            ->where('user_id', $userId)
            ->find($id);
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function createForUser(int $userId, array $attributes): StudySession
    {
        /** @var StudySession $session */
        $session = $this->model->newQuery()->create([
            ...$attributes,
            'user_id' => $userId,
        ]);

        return $session->load('subject');
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function updateForUser(int $userId, int $id, array $attributes): ?StudySession
    {
        $session = $this->findForUser($userId, $id);

        if ($session === null) {
            return null;
        }

        $session->update($attributes);

        return $session->refresh()->load('subject');
    }

    public function deleteForUser(int $userId, int $id): bool
    {
        $session = $this->findForUser($userId, $id);

        if ($session === null) {
            return false;
        }

        return (bool) $session->delete();
    }

    public function countByUser(int $userId): int
    {
        return $this->model->newQuery()->where('user_id', $userId)->count();
    }

    public function totalDurationByUser(int $userId): int
    {
        return (int) $this->model->newQuery()
            ->where('user_id', $userId)
            ->sum('duration_seconds');
    }

    public function countByUserAndSubject(int $userId, int $subjectId): int
    {
        return $this->model->newQuery()
            ->where('user_id', $userId)
            ->where('subject_id', $subjectId)
            ->count();
    }

    public function totalDurationByUserAndSubject(int $userId, int $subjectId): int
    {
        return (int) $this->model->newQuery()
            ->where('user_id', $userId)
            ->where('subject_id', $subjectId)
            ->sum('duration_seconds');
    }

    public function averageDurationByUserAndSubject(int $userId, int $subjectId): int
    {
        return (int) round((float) $this->model->newQuery()
            ->where('user_id', $userId)
            ->where('subject_id', $subjectId)
            ->avg('duration_seconds'));
    }
}
