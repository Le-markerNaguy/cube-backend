<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class Controller
{
    protected function apiResponse($data = null, string $message = '', bool $success = true, int $status = 200, $pagination = null): JsonResponse
    {
        $payload = [
            'success' => $success,
            'data' => $data,
            'message' => $message,
            'pagination' => null
        ];

        if ($pagination instanceof LengthAwarePaginator) {
            $payload['pagination'] = [
                'total' => $pagination->total(),
                'per_page' => $pagination->perPage(),
                'current_page' => $pagination->currentPage(),
                'last_page' => $pagination->lastPage()
            ];
        } elseif (is_array($pagination)) {
            $payload['pagination'] = $pagination;
        }

        return response()->json($payload, $status);
    }
}
