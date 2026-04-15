<?php

namespace App\Http\Controllers\Api;

use App\DTOs\TranslationDto;
use App\DTOs\TranslationSearchCriteria;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\IndexTranslationValueRequest;
use App\Http\Requests\Api\TranslationValueRequest;
use App\Http\Resources\TranslationValueResource;
use App\Services\TranslationValueService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;

class TranslationValueController extends Controller
{
    public function __construct(
        private readonly TranslationValueService $translationValueService,
    ) {}

    public function index(IndexTranslationValueRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $criteria = TranslationSearchCriteria::fromValidated(Arr::only($validated, [
            'locale', 'locale_id', 'tag', 'tag_id', 'key', 'content',
        ]));
        $perPage = (int) ($validated['per_page'] ?? config('translation.pagination.default_per_page', 50));

        $paginator = $this->translationValueService->searchPaginated($criteria, $perPage);

        return TranslationValueResource::collection($paginator)->response();
    }

    public function store(TranslationValueRequest $request): JsonResponse
    {
        $row = $this->translationValueService->upsert(
            TranslationDto::fromArray($request->validated())
        )->load(['translationKey', 'locale']);

        return (new TranslationValueResource($row))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(int $translation): JsonResponse
    {
        $model = $this->translationValueService->find($translation);
        abort_if($model === null, Response::HTTP_NOT_FOUND);
        $model->load(['translationKey', 'locale']);

        return (new TranslationValueResource($model))->response();
    }

    public function update(TranslationValueRequest $request, int $translation): JsonResponse
    {
        $existing = $this->translationValueService->find($translation);
        abort_if($existing === null, Response::HTTP_NOT_FOUND);

        $updated = $this->translationValueService->updateValue(
            $translation,
            $request->validated('value')
        )->load(['translationKey', 'locale']);

        return (new TranslationValueResource($updated))->response();
    }

    public function destroy(int $translation): Response
    {
        $existing = $this->translationValueService->find($translation);
        abort_if($existing === null, Response::HTTP_NOT_FOUND);

        $this->translationValueService->delete($translation);

        return response()->noContent();
    }
}
