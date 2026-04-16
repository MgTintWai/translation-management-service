<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'TagAttributes',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'mobile'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2025-01-15T12:00:00+00:00'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2025-01-15T12:00:00+00:00'),
    ]
)]
final class TagAttributesSchema {}
