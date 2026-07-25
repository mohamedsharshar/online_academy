<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\JsonResponse;

class HealthCheckController extends BaseApiController
{
    /**
     * Return the API health status.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'API V1 is up and running.',
            'data' => null,
            'meta' => null,
            'errors' => null,
        ]);
    }
}
