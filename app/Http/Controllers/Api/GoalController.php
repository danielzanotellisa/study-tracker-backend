<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Abstracts\AbstractController;
use App\Http\Requests\StoreGoalRequest;
use App\Http\Requests\UpdateGoalRequest;
use App\Http\Resources\GoalResource;
use App\Models\User;
use App\Services\GoalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class GoalController extends AbstractController
{
    public function __construct(private readonly GoalService $goalService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $goals = $this->goalService->list($user);

        return $this->paginated(
            $goals,
            GoalResource::collection($goals->getCollection()),
            'Goals retrieved.'
        );
    }

    public function store(StoreGoalRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $goal = $this->goalService->createForUser($user, $request->validated());

        return $this->success(GoalResource::make($goal), 'Goal created.', 201);
    }

    public function show(Request $request, int $goal): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $goal = $this->goalService->findForUser($user, $goal);

        if ($goal === null) {
            return $this->error('Goal not found.', 404);
        }

        return $this->success(GoalResource::make($goal), 'Goal retrieved.');
    }

    public function update(UpdateGoalRequest $request, int $goal): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $goal = $this->goalService->updateForUser($user, $goal, $request->validated());

        if ($goal === null) {
            return $this->error('Goal not found.', 404);
        }

        return $this->success(GoalResource::make($goal), 'Goal updated.');
    }

    public function destroy(Request $request, int $goal): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $deleted = $this->goalService->deleteForUser($user, $goal);

        if (! $deleted) {
            return $this->error('Goal not found.', 404);
        }

        return response()->json(null, 204);
    }
}
