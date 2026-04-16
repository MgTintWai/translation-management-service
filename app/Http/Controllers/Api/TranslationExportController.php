<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\IndexTranslationExportRequest;
use App\OpenApi\OpenApiSchemaRef;
use App\OpenApi\OpenApiTags;
use App\Services\TranslationExportService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class TranslationExportController extends Controller
{
    public function __construct(
        private readonly TranslationExportService $translationExportService,
    ) {}

    #[OA\Get(
        path: '/api/translations/export',
        operationId: 'translationsExport',
        description: 'Flat JSON export for frontends. Optional `locale` filters to one locale code. `Cache-Control` may be set when `TRANSLATION_EXPORT_HTTP_MAX_AGE` is configured.',
        tags: [OpenApiTags::EXPORT],
        parameters: [
            new OA\Parameter(
                name: 'locale',
                in: 'query',
                required: false,
                description: 'Locale code (must exist in `locales.code`)',
                schema: new OA\Schema(type: 'string', maxLength: 16)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Top-level keys are locale codes; each value is a flat map of translation key → string.',
                content: new OA\JsonContent(ref: OpenApiSchemaRef::TRANSLATION_EXPORT_PAYLOAD)
            ),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: OpenApiSchemaRef::HTTP_VALIDATION_ERROR)),
        ]
    )]
    public function index(IndexTranslationExportRequest $request): JsonResponse
    {
        $locale = $request->validated('locale') ?? null;

        $response = response()->json(
            $this->translationExportService->export($locale)
        );

        $this->applyExportHttpCacheHeaders($response);

        return $response;
    }

    // CDN cache headers
    private function applyExportHttpCacheHeaders(JsonResponse $response): void
    {
        $maxAge = (int) config('translation.export_http_max_age', 0);
        if ($maxAge <= 0) {
            return;
        }

        $sMaxAge = (int) config('translation.export_http_s_maxage', 0);
        if ($sMaxAge <= 0) {
            $sMaxAge = $maxAge;
        }

        $response->headers->set(
            'Cache-Control',
            sprintf('public, max-age=%d, s-maxage=%d', $maxAge, $sMaxAge)
        );
    }
}
