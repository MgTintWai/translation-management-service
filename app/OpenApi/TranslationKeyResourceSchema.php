<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'TranslationKeyResource',
    type: 'object',
    properties: [
        new OA\Property(property: 'data', ref: OpenApiSchemaRef::TRANSLATION_KEY_ATTRIBUTES),
    ]
)]
final class TranslationKeyResourceSchema {}
