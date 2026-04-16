<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

/**
 * Documents `GET /api/health` (closure route in `routes/api.php`).
 */
#[OA\Get(
    path: '/api/health',
    operationId: 'healthCheck',
    description: 'Liveness probe; no authentication required.',
    tags: [OpenApiTags::HEALTH],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Service is up',
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'status', type: 'string', example: 'ok'),
                ]
            )
        ),
    ]
)]
final class HealthRouteDocumentation {}
