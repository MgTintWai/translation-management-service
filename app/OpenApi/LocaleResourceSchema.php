<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'LocaleResource',
    type: 'object',
    properties: [
        new OA\Property(property: 'data', ref: OpenApiSchemaRef::LOCALE_ATTRIBUTES),
    ]
)]
final class LocaleResourceSchema {}
