<?php

namespace App\Http\Controllers\Api;

use App\DTOs\TranslationKeyDto;
use App\DTOs\TranslationTagsSyncDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\IndexTranslationKeyRequest;
use App\Http\Requests\Api\SyncTranslationTagsRequest;
use App\Http\Requests\Api\TranslationKeyRequest;
use App\Http\Resources\TranslationKeyResource;
use App\OpenApi\OpenApiSchemaRef;
use App\OpenApi\OpenApiTags;
use App\Services\TranslationKeyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class TranslationKeyController extends Controller
{
    public function __construct(
        private readonly TranslationKeyService $translationKeyService,
    ) {}

    #[OA\Get(
        path: '/api/translation-keys',
        operationId: 'translationKeysIndex',
        tags: [OpenApiTags::TRANSLATION_KEYS],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', minimum: 1)),
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', minimum: 1)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Paginated list', content: new OA\JsonContent(ref: OpenApiSchemaRef::TRANSLATION_KEYS_PAGINATED)),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: OpenApiSchemaRef::HTTP_VALIDATION_ERROR)),
        ]
    )]
    public function index(IndexTranslationKeyRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $perPage = (int) ($validated['per_page'] ?? config('translation.pagination.default_per_page', 50));

        $paginator = $this->translationKeyService->listPaginated($perPage);

        return TranslationKeyResource::collection($paginator)->response();
    }

    #[OA\Post(
        path: '/api/translation-keys',
        operationId: 'translationKeysStore',
        tags: [OpenApiTags::TRANSLATION_KEYS],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['key'],
                properties: [
                    new OA\Property(property: 'key', type: 'string', maxLength: 255, example: 'welcome.title'),
                    new OA\Property(property: 'description', type: 'string', nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Created', content: new OA\JsonContent(ref: OpenApiSchemaRef::TRANSLATION_KEY_RESOURCE)),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: OpenApiSchemaRef::HTTP_VALIDATION_ERROR)),
        ]
    )]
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

    #[OA\Get(
        path: '/api/translation-keys/{translation_key}',
        operationId: 'translationKeysShow',
        tags: [OpenApiTags::TRANSLATION_KEYS],
        parameters: [
            new OA\Parameter(name: 'translation_key', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Translation key with tags', content: new OA\JsonContent(ref: OpenApiSchemaRef::TRANSLATION_KEY_RESOURCE)),
            new OA\Response(response: 404, description: 'Not found'),
        ]
    )]
    public function show(int $translation_key): JsonResponse
    {
        $model = $this->translationKeyService->find($translation_key);
        abort_if($model === null, Response::HTTP_NOT_FOUND);
        $model->load([
            'tags' => fn ($query) => $query->select('tags.id', 'tags.name'),
        ]);

        return (new TranslationKeyResource($model))->response();
    }

    #[OA\Put(
        path: '/api/translation-keys/{translation_key}',
        operationId: 'translationKeysUpdate',
        tags: [OpenApiTags::TRANSLATION_KEYS],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'translation_key', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'key', type: 'string', maxLength: 255),
                    new OA\Property(property: 'description', type: 'string', nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Updated', content: new OA\JsonContent(ref: OpenApiSchemaRef::TRANSLATION_KEY_RESOURCE)),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Not found'),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: OpenApiSchemaRef::HTTP_VALIDATION_ERROR)),
        ]
    )]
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

    #[OA\Delete(
        path: '/api/translation-keys/{translation_key}',
        operationId: 'translationKeysDestroy',
        tags: [OpenApiTags::TRANSLATION_KEYS],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'translation_key', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'No content'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Not found'),
        ]
    )]
    public function destroy(int $translation_key): Response
    {
        $existing = $this->translationKeyService->find($translation_key);
        abort_if($existing === null, Response::HTTP_NOT_FOUND);

        $this->translationKeyService->delete($translation_key);

        return response()->noContent();
    }

    #[OA\Put(
        path: '/api/translation-keys/{translation_key}/tags',
        operationId: 'translationKeysSyncTags',
        description: 'Replace the set of tags attached to this translation key.',
        tags: [OpenApiTags::TRANSLATION_KEYS],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'translation_key', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['tag_ids'],
                properties: [
                    new OA\Property(
                        property: 'tag_ids',
                        type: 'array',
                        items: new OA\Items(type: 'integer'),
                        example: [1, 2]
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Key with synced tags', content: new OA\JsonContent(ref: OpenApiSchemaRef::TRANSLATION_KEY_RESOURCE)),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Not found'),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: OpenApiSchemaRef::HTTP_VALIDATION_ERROR)),
        ]
    )]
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
