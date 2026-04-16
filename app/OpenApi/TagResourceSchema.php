<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'TagResource',
    type: 'object',
    properties: [
        new OA\Property(property: 'data', ref: OpenApiSchemaRef::TAG_ATTRIBUTES),
    ]
)]
final class TagResourceSchema {}
