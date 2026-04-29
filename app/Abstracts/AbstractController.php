<?php

declare(strict_types=1);

namespace App\Abstracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Routing\Controller;

abstract class AbstractController extends Controller
{
    protected function success(mixed $data, string $message = 'OK', int $statusCode = 200): JsonResponse
    {
        return response()->json([
            'data' => $data,
            'message' => $message,
            'status' => $statusCode,
        ], $statusCode);
    }

    /**
     * @param array<int|string, mixed> $errors
     */
    protected function error(string $message, int $statusCode = 400, array $errors = []): JsonResponse
    {
        $response = [
            'data' => null,
            'message' => $message,
            'status' => $statusCode,
        ];

        if ($errors !== []) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }

    protected function paginated(
        LengthAwarePaginator $paginator,
        AnonymousResourceCollection|array $items,
        string $message = 'OK'
    ): JsonResponse {
        return response()->json([
            'data' => $items,
            'message' => $message,
            'status' => 200,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }
}
