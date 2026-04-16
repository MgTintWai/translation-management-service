<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'TagCollection',
    type: 'object',
    properties: [
        new OA\Property(
            property: 'data',
            type: 'array',
            items: new OA\Items(ref: OpenApiSchemaRef::TAG_ATTRIBUTES)
        ),
    ]
)]
final class TagCollectionSchema {}
