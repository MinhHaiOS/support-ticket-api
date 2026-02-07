<?php

namespace App\Http\Controllers;

use App\Services\HealthService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class HealthController extends Controller
{
    use ApiResponse;

    public function __construct(private HealthService $healthService)
    {
    }

    /**
     * Check application health status.
     *
     * @return JsonResponse
     */
    public function __invoke(): JsonResponse
    {
        $checks = $this->healthService->checkHealth();

        $healthy = !in_array(false, $checks, true);
        $status = $healthy ? 'healthy' : 'degraded';

        return $this->successResponse([
            'status' => $status,
            'checks' => $checks,
            'timestamp' => now()->toIso8601String(),
        ], '', $healthy ? 200 : 503);
    }
}
