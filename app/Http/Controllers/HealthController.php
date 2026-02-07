<?php

namespace App\Http\Controllers;

use App\Services\HealthService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

/**
 * Health check controller.
 *
 * Provides application health status endpoint.
 *
 * @author Support Ticket System
 *
 * @since 1.0.0
 */
class HealthController extends Controller
{
    use ApiResponse;

    public function __construct(private HealthService $healthService)
    {
    }

    /**
     * Check application health status.
     */
    #[OA\Get(
        path: '/api/health',
        operationId: 'healthCheck',
        summary: 'Health check endpoint',
        description: 'Returns the health status of the application including database and cache connectivity.',
        tags: ['Health'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Application is healthy',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'status', type: 'string', enum: ['healthy', 'degraded'], example: 'healthy'),
                                new OA\Property(
                                    property: 'checks',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(property: 'database', type: 'boolean', example: true),
                                        new OA\Property(property: 'cache', type: 'boolean', example: true),
                                    ]
                                ),
                                new OA\Property(property: 'timestamp', type: 'string', format: 'date-time'),
                            ]
                        ),
                    ],
                ),
            ),
            new OA\Response(
                response: 503,
                description: 'Application is degraded',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'status', type: 'string', example: 'degraded'),
                                new OA\Property(property: 'checks', type: 'object'),
                                new OA\Property(property: 'timestamp', type: 'string', format: 'date-time'),
                            ]
                        ),
                    ],
                ),
            ),
        ],
    )]
    public function __invoke(): JsonResponse
    {
        $checks = $this->healthService->checkHealth();

        $healthy = ! in_array(false, $checks, true);
        $status = $healthy ? 'healthy' : 'degraded';

        return $this->successResponse([
            'status' => $status,
            'checks' => $checks,
            'timestamp' => now()->toIso8601String(),
        ], '', $healthy ? 200 : 503);
    }
}
