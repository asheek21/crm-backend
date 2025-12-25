<?php

use Illuminate\Http\JsonResponse;

if (! function_exists('errorResponse')) {
    function errorResponse(string $message,array $errors = [],int $code = 422): JsonResponse {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $code);
    }
}

if (! function_exists('successResponse')) {
    function successResponse(array $data = [],int $code = 200): JsonResponse {
        return response()->json([
            'success' => true,
            'data' => $data,
        ], $code);
    }
}

if (! function_exists('loginSuccessResponse')) {
    function loginSuccessResponse(array $data = []): JsonResponse {
        return response()->json([
            'success' => true,
            'data' => $data,
        ])->cookie('auth_token', $data['token'], 60 * 24 * 7, '/', null, true, true, false, 'strict');
    }
}