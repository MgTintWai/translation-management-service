<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'TranslationValueResource',
    type: 'object',
    properties: [
        new OA\Property(
            property: 'data',
            type: 'object',
            properties: [
                new OA\Property(property: 'id', type: 'integer', example: 10),
                new OA\Property(property: 'translation_key_id', type: 'integer', example: 1),
                new OA\Property(property: 'locale_id', type: 'integer', example: 1),
                new OA\Property(property: 'value', type: 'string', example: 'Hello'),
                new OA\Property(property: 'translation_key', ref: OpenApiSchemaRef::TRANSLATION_KEY_ATTRIBUTES),
                new OA\Property(property: 'locale', ref: OpenApiSchemaRef::LOCALE_ATTRIBUTES),
                new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
            ]
        ),
    ]
)]
final class TranslationValueResourceSchema {}
