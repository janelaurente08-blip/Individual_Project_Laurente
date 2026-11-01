<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponses
{
    protected function ok(string $message, mixed $data = null): JsonResponse
    {
        return response()->json([
            'data' => $data,
            'message' => $message,
            'status' => 200,
        ], 200);
    }

    protected function error(string $message, int $statusCode): JsonResponse
    {
        return response()->json([
            'data' => null,
            'message' => $message,
            'status' => $statusCode,
        ], $statusCode);
    }
}
