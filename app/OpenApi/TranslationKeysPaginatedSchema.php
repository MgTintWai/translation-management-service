<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'TranslationKeysPaginated',
    type: 'object',
    properties: [
        new OA\Property(
            property: 'data',
            type: 'array',
            items: new OA\Items(ref: OpenApiSchemaRef::TRANSLATION_KEY_ATTRIBUTES)
        ),
        new OA\Property(property: 'links', type: 'object', example: [
            'first' => 'http://localhost:8000/api/translation-keys?page=1',
            'last' => 'http://localhost:8000/api/translation-keys?page=3',
            'prev' => null,
            'next' => 'http://localhost:8000/api/translation-keys?page=2',
        ]),
        new OA\Property(property: 'meta', type: 'object', example: [
            'current_page' => 1,
            'from' => 1,
            'last_page' => 3,
            'per_page' => 50,
            'to' => 50,
            'total' => 120,
        ]),
    ]
)]
final class TranslationKeysPaginatedSchema {}
