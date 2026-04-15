<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\IndexTranslationExportRequest;
use App\Services\TranslationExportService;
use Illuminate\Http\JsonResponse;

class TranslationExportController extends Controller
{
    public function __construct(
        private readonly TranslationExportService $translationExportService,
    ) {}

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
