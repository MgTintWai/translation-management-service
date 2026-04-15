<?php

namespace App\Http\Controllers\Api;

use App\DTOs\TranslationKeyDto;
use App\DTOs\TranslationTagsSyncDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\IndexTranslationKeyRequest;
use App\Http\Requests\Api\SyncTranslationTagsRequest;
use App\Http\Requests\Api\TranslationKeyRequest;
use App\Http\Resources\TranslationKeyResource;
use App\Services\TranslationKeyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class TranslationKeyController extends Controller
{
    public function __construct(
        private readonly TranslationKeyService $translationKeyService,
    ) {}

    public function index(IndexTranslationKeyRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $perPage = (int) ($validated['per_page'] ?? config('translation.pagination.default_per_page', 50));

        $paginator = $this->translationKeyService->listPaginated($perPage);

        return TranslationKeyResource::collection($paginator)->response();
    }

    public function store(TranslationKeyRequest $request): JsonResponse
    {
        $key = $this->translationKeyService->create(
            TranslationKeyDto::fromArray($request->validated())
        )->load([
            'tags' => fn ($query) => $query->select('tags.id', 'tags.name'),
        ]);

        return (new TranslationKeyResource($key))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(int $translation_key): JsonResponse
    {
        $model = $this->translationKeyService->find($translation_key);
        abort_if($model === null, Response::HTTP_NOT_FOUND);
        $model->load([
            'tags' => fn ($query) => $query->select('tags.id', 'tags.name'),
        ]);

        return (new TranslationKeyResource($model))->response();
    }

    public function update(TranslationKeyRequest $request, int $translation_key): JsonResponse
    {
        $existing = $this->translationKeyService->find($translation_key);
        abort_if($existing === null, Response::HTTP_NOT_FOUND);

        $patch = $request->validated();
        $dto = TranslationKeyDto::fromArray([
            'key' => $patch['key'] ?? $existing->key,
            'description' => array_key_exists('description', $patch) ? $patch['description'] : $existing->description,
        ]);

        $updated = $this->translationKeyService->update($translation_key, $dto)->load([
            'tags' => fn ($query) => $query->select('tags.id', 'tags.name'),
        ]);

        return (new TranslationKeyResource($updated))->response();
    }

    public function destroy(int $translation_key): Response
    {
        $existing = $this->translationKeyService->find($translation_key);
        abort_if($existing === null, Response::HTTP_NOT_FOUND);

        $this->translationKeyService->delete($translation_key);

        return response()->noContent();
    }

    public function syncTags(SyncTranslationTagsRequest $request, int $translation_key): JsonResponse
    {
        $existing = $this->translationKeyService->find($translation_key);
        abort_if($existing === null, Response::HTTP_NOT_FOUND);

        $dto = TranslationTagsSyncDto::fromArray([
            'translation_key_id' => $translation_key,
            'tag_ids' => $request->validated('tag_ids'),
        ]);

        $this->translationKeyService->syncTags($dto);

        return (new TranslationKeyResource($existing->fresh()->load([
            'tags' => fn ($query) => $query->select('tags.id', 'tags.name'),
        ])))->response();
    }
}
