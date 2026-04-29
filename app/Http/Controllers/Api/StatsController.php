<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Abstracts\AbstractController;
use App\Models\User;
use App\Services\StatsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class StatsController extends AbstractController
{
    public function __construct(private readonly StatsService $statsService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return $this->success($this->statsService->global($user), 'Stats retrieved.');
    }

    public function subject(Request $request, int $id): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return $this->success($this->statsService->subject($user, $id), 'Subject stats retrieved.');
    }
}
