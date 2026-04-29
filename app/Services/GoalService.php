<?php

declare(strict_types=1);

namespace App\Services;

use App\Abstracts\AbstractService;
use App\Models\Goal;
use App\Models\User;
use App\Repositories\GoalRepository;
use App\Repositories\SubjectRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

final class GoalService extends AbstractService
{
    public function __construct(
        private readonly GoalRepository $goalRepository,
        private readonly SubjectRepository $subjectRepository,
    ) {
        parent::__construct($goalRepository);
    }

    public function list(User $user): LengthAwarePaginator
    {
        return $this->goalRepository->paginateByUser((int) $user->id);
    }

    public function findForUser(User $user, int $id): ?Goal
    {
        return $this->goalRepository->findForUser((int) $user->id, $id);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function createForUser(User $user, array $payload): Goal
    {
        $this->assertSubjectOwnershipIfPresent((int) $user->id, $payload);

        $goal = $this->goalRepository->createForUser((int) $user->id, [
            ...$payload,
            'current_value' => (int) ($payload['current_value'] ?? 0),
        ]);

        return $this->syncCompletion($goal);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function updateForUser(User $user, int $id, array $payload): ?Goal
    {
        $this->assertSubjectOwnershipIfPresent((int) $user->id, $payload);

        $goal = $this->goalRepository->updateForUser((int) $user->id, $id, $payload);

        if ($goal === null) {
            return null;
        }

        return $this->syncCompletion($goal);
    }

    public function deleteForUser(User $user, int $id): bool
    {
        return $this->goalRepository->deleteForUser((int) $user->id, $id);
    }

    private function syncCompletion(Goal $goal): Goal
    {
        $completed = (int) $goal->current_value >= (int) $goal->target_value;

        $goal->update([
            'completed_at' => $completed ? now() : null,
        ]);

        return $goal->refresh()->load('subject');
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function assertSubjectOwnershipIfPresent(int $userId, array $payload): void
    {
        if (! array_key_exists('subject_id', $payload) || $payload['subject_id'] === null) {
            return;
        }

        $subject = $this->subjectRepository->findForUser($userId, (int) $payload['subject_id']);

        if ($subject !== null) {
            return;
        }

        throw ValidationException::withMessages([
            'subject_id' => ['Subject not found for authenticated user.'],
        ]);
    }
}
