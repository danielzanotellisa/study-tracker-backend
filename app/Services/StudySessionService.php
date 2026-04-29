<?php

declare(strict_types=1);

namespace App\Services;

use App\Abstracts\AbstractService;
use App\Models\StudySession;
use App\Models\User;
use App\Repositories\StudySessionRepository;
use App\Repositories\SubjectRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

final class StudySessionService extends AbstractService
{
    public function __construct(
        private readonly StudySessionRepository $studySessionRepository,
        private readonly SubjectRepository $subjectRepository,
    ) {
        parent::__construct($studySessionRepository);
    }

    public function list(User $user): LengthAwarePaginator
    {
        return $this->studySessionRepository->paginateByUser((int) $user->id);
    }

    public function findForUser(User $user, int $id): ?StudySession
    {
        return $this->studySessionRepository->findForUser((int) $user->id, $id);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function createForUser(User $user, array $payload): StudySession
    {
        $this->assertSubjectOwnership((int) $user->id, (int) $payload['subject_id']);

        return $this->studySessionRepository->createForUser((int) $user->id, $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function updateForUser(User $user, int $id, array $payload): ?StudySession
    {
        if (isset($payload['subject_id'])) {
            $this->assertSubjectOwnership((int) $user->id, (int) $payload['subject_id']);
        }

        return $this->studySessionRepository->updateForUser((int) $user->id, $id, $payload);
    }

    public function deleteForUser(User $user, int $id): bool
    {
        return $this->studySessionRepository->deleteForUser((int) $user->id, $id);
    }

    private function assertSubjectOwnership(int $userId, int $subjectId): void
    {
        $subject = $this->subjectRepository->findForUser($userId, $subjectId);

        if ($subject !== null) {
            return;
        }

        throw ValidationException::withMessages([
            'subject_id' => ['Subject not found for authenticated user.'],
        ]);
    }
}
