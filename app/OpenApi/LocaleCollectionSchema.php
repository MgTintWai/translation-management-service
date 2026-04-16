<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'LocaleCollection',
    type: 'object',
    properties: [
        new OA\Property(
            property: 'data',
            type: 'array',
            items: new OA\Items(ref: OpenApiSchemaRef::LOCALE_ATTRIBUTES)
        ),
    ]
)]
final class LocaleCollectionSchema {}