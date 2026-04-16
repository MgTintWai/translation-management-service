<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'TranslationKeyAttributes',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'key', type: 'string', example: 'app.greet'),
        new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Greeting line'),
        new OA\Property(
            property: 'tags',
            type: 'array',
            items: new OA\Items(ref: OpenApiSchemaRef::TRANSLATION_KEY_TAG)
        ),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ]
)]
final class TranslationKeyAttributesSchema {}
