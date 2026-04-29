<?php

declare(strict_types=1);

namespace App\Services;

use App\Abstracts\AbstractService;
use App\Models\User;
use App\Repositories\GoalRepository;
use App\Repositories\StudySessionRepository;
use App\Repositories\SubjectRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;

final class StatsService extends AbstractService
{
    public function __construct(
        private readonly StudySessionRepository $studySessionRepository,
        private readonly GoalRepository $goalRepository,
        private readonly SubjectRepository $subjectRepository,
    ) {
        parent::__construct($studySessionRepository);
    }

    /**
     * @return array<string, int|float>
     */
    public function global(User $user): array
    {
        $userId = (int) $user->id;
        $totalSeconds = $this->studySessionRepository->totalDurationByUser($userId);

        return [
            'total_sessions' => $this->studySessionRepository->countByUser($userId),
            'total_study_time_seconds' => $totalSeconds,
            'total_study_time_hours' => round($totalSeconds / 3600, 2),
            'subjects_count' => $this->subjectRepository->countByUser($userId),
            'goals_total' => $this->goalRepository->countByUser($userId),
            'goals_completed' => $this->goalRepository->completedCountByUser($userId),
        ];
    }

    /**
     * @return array<string, int|float>
     */
    public function subject(User $user, int $subjectId): array
    {
        $userId = (int) $user->id;
        $subject = $this->subjectRepository->findForUser($userId, $subjectId);

        if ($subject === null) {
            throw new ModelNotFoundException('Subject not found.');
        }

        $totalSeconds = $this->studySessionRepository->totalDurationByUserAndSubject($userId, $subjectId);

        return [
            'subject_id' => $subjectId,
            'subject_name' => $subject->name,
            'total_sessions' => $this->studySessionRepository->countByUserAndSubject($userId, $subjectId),
            'total_study_time_seconds' => $totalSeconds,
            'total_study_time_hours' => round($totalSeconds / 3600, 2),
            'average_session_seconds' => $this->studySessionRepository->averageDurationByUserAndSubject($userId, $subjectId),
        ];
    }
}
