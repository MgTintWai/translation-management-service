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

        return response()->json(
            $this->translationExportService->export($locale)
        );
    }
}
