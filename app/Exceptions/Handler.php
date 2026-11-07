<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;

class Handler extends ExceptionHandler
{
    protected function ok(string $message, mixed $data = null): JsonResponse
    {
        return response()->json([
            'data' => $data,
            'message' => $message,
            'status' => 200,
        ], 200);
    }

    protected function success(string $message, mixed $data = null, int $statusCode = 200): JsonResponse
    {
        return response()->json([
            'data' => $data,
            'message' => $message,
            'status' => $statusCode
        ], $statusCode);
    }

    protected function error(string|array $errors = [], ?int $statusCode = null): JsonResponse
    {
        if (is_string($errors)) {
            return response()->json([
                'data' => null,
                'message' => $errors,
                'status' => $statusCode,
            ], $statusCode ?? 400);
        }

        $status = $statusCode ?? ($errors[0]['status'] ?? 500);
        $status = ($status < 100 || $status > 599) ? 500 : $status;

        return response()->json(['errors' => $errors], $status);
    }

    protected function notAuthorized(string $message): JsonResponse
    {
        return $this->error([
            'status' => 403,
            'message' => $message,
            'source' => ''
        ]);
    }
}