<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'HttpValidationError',
    type: 'object',
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'The given data was invalid.'),
        new OA\Property(
            property: 'errors',
            type: 'object',
            example: [
                'email' => ['These credentials do not match our records.'],
                'code' => ['The code has already been taken.'],
            ]
        ),
    ]
)]
final class HttpValidationErrorSchema {}
