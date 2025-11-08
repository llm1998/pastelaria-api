<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

trait HttpResponseTrait
{
    /**
     * Standardized JSON response.
     *
     * @param bool $success
     * @param string $message
     * @param array|object|null $data
     * @param int $statusCode
     * @return JsonResponse
     */
    public function response(
        bool $success = true,
        string $message = '',
        array|object|null $data = null,
        int $code = Response::HTTP_OK
    ): JsonResponse {
        return response()->json([
            'success' => $success,
            'message' => $message,
            'data' => $data,
        ], $code);
    }
}
