<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'AuthUser',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Dev User'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'dev@example.com'),
    ]
)]
final class AuthUserSchema {}
