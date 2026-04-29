<?php

declare(strict_types=1);

namespace App\Services;

use App\Abstracts\AbstractService;
use App\Models\Subject;
use App\Models\User;
use App\Repositories\SubjectRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class SubjectService extends AbstractService
{
    public function __construct(private readonly SubjectRepository $subjectRepository)
    {
        parent::__construct($subjectRepository);
    }

    public function list(User $user): LengthAwarePaginator
    {
        return $this->subjectRepository->paginateByUser((int) $user->id);
    }

    public function findForUser(User $user, int $id): ?Subject
    {
        return $this->subjectRepository->findForUser((int) $user->id, $id);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function createForUser(User $user, array $payload): Subject
    {
        return $this->subjectRepository->createForUser((int) $user->id, $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function updateForUser(User $user, int $id, array $payload): ?Subject
    {
        return $this->subjectRepository->updateForUser((int) $user->id, $id, $payload);
    }

    public function deleteForUser(User $user, int $id): bool
    {
        return $this->subjectRepository->deleteForUser((int) $user->id, $id);
    }
}
