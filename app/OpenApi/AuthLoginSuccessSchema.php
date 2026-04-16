<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'AuthLoginSuccess',
    type: 'object',
    properties: [
        new OA\Property(property: 'token', type: 'string', example: '1|abcdefghijklmnopqrstuvwxyz0123456789ABCDEF'),
        new OA\Property(property: 'token_type', type: 'string', example: 'Bearer'),
        new OA\Property(property: 'user', ref: OpenApiSchemaRef::AUTH_USER),
    ]
)]
final class AuthLoginSuccessSchema {}