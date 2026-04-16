<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

/**
 * OpenAPI 3 root — scanned by L5-Swagger (swagger-php).
 */
#[OA\OpenApi(
    openapi: '3.0.0',
    info: new OA\Info(
        title: 'Translation Management Service',
        version: '1.0.0',
        description: 'Locales, tags, translation keys/values, JSON export for frontends, and Sanctum token auth for mutating operations.',
    ),
    servers: [
        new OA\Server(
            url: 'http://localhost:8000',
            description: 'Local development (set APP_URL when deploying)'
        ),
    ],
    components: new OA\Components(
        securitySchemes: [
            new OA\SecurityScheme(
                securityScheme: 'sanctum',
                type: 'http',
                scheme: 'bearer',
                bearerFormat: 'Sanctum',
                description: 'Personal access token from `POST /api/auth/login`. Use the Authorize button and paste: `Bearer {token}` or just the raw token depending on UI.',
            ),
        ],
    ),
)]
final class OpenApiSpec {}
