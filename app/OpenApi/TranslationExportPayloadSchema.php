<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'TranslationExportPayload',
    type: 'object',
    example: [
        'en' => [
            'app.greet' => 'Hello',
            'app.farewell' => 'Goodbye',
        ],
        'fr' => [
            'app.greet' => 'Bonjour',
        ],
    ]
)]
final class TranslationExportPayloadSchema {}
