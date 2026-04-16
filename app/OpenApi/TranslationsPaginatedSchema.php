<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'TranslationsPaginated',
    type: 'object',
    properties: [
        new OA\Property(
            property: 'data',
            type: 'array',
            items: new OA\Items(type: 'object')
        ),
        new OA\Property(property: 'links', type: 'object'),
        new OA\Property(property: 'meta', type: 'object', example: [
            'current_page' => 1,
            'per_page' => 50,
            'total' => 42,
        ]),
    ]
)]
final class TranslationsPaginatedSchema {}
