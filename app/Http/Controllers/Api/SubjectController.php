<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Abstracts\AbstractController;
use App\Http\Requests\StoreSubjectRequest;
use App\Http\Requests\UpdateSubjectRequest;
use App\Http\Resources\SubjectResource;
use App\Models\User;
use App\Services\SubjectService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class SubjectController extends AbstractController
{
    public function __construct(private readonly SubjectService $subjectService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $subjects = $this->subjectService->list($user);

        return $this->paginated(
            $subjects,
            SubjectResource::collection($subjects->getCollection()),
            'Subjects retrieved.'
        );
    }

    public function store(StoreSubjectRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $subject = $this->subjectService->createForUser($user, $request->validated());

        return $this->success(SubjectResource::make($subject), 'Subject created.', 201);
    }

    public function show(Request $request, int $subject): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $subject = $this->subjectService->findForUser($user, $subject);

        if ($subject === null) {
            return $this->error('Subject not found.', 404);
        }

        return $this->success(SubjectResource::make($subject), 'Subject retrieved.');
    }

    public function update(UpdateSubjectRequest $request, int $subject): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $subject = $this->subjectService->updateForUser($user, $subject, $request->validated());

        if ($subject === null) {
            return $this->error('Subject not found.', 404);
        }

        return $this->success(SubjectResource::make($subject), 'Subject updated.');
    }

    public function destroy(Request $request, int $subject): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $deleted = $this->subjectService->deleteForUser($user, $subject);

        if (! $deleted) {
            return $this->error('Subject not found.', 404);
        }

        return response()->json(null, 204);
    }
}
