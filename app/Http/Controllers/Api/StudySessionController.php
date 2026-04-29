<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Abstracts\AbstractController;
use App\Http\Requests\StoreStudySessionRequest;
use App\Http\Requests\UpdateStudySessionRequest;
use App\Http\Resources\StudySessionResource;
use App\Models\User;
use App\Services\StudySessionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class StudySessionController extends AbstractController
{
    public function __construct(private readonly StudySessionService $studySessionService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $sessions = $this->studySessionService->list($user);

        return $this->paginated(
            $sessions,
            StudySessionResource::collection($sessions->getCollection()),
            'Study sessions retrieved.'
        );
    }

    public function store(StoreStudySessionRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $session = $this->studySessionService->createForUser($user, $request->validated());

        return $this->success(StudySessionResource::make($session), 'Study session created.', 201);
    }

    public function show(Request $request, int $study_session): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $session = $this->studySessionService->findForUser($user, $study_session);

        if ($session === null) {
            return $this->error('Study session not found.', 404);
        }

        return $this->success(StudySessionResource::make($session), 'Study session retrieved.');
    }

    public function update(UpdateStudySessionRequest $request, int $study_session): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $session = $this->studySessionService->updateForUser($user, $study_session, $request->validated());

        if ($session === null) {
            return $this->error('Study session not found.', 404);
        }

        return $this->success(StudySessionResource::make($session), 'Study session updated.');
    }

    public function destroy(Request $request, int $study_session): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $deleted = $this->studySessionService->deleteForUser($user, $study_session);

        if (! $deleted) {
            return $this->error('Study session not found.', 404);
        }

        return response()->json(null, 204);
    }
}
