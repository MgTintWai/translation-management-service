<?php

namespace App\Http\Controllers\Api;

use App\DTOs\TranslationDto;
use App\DTOs\TranslationSearchCriteria;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\IndexTranslationValueRequest;
use App\Http\Requests\Api\TranslationValueRequest;
use App\Http\Resources\TranslationValueResource;
use App\OpenApi\OpenApiSchemaRef;
use App\OpenApi\OpenApiTags;
use App\Services\TranslationValueService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use OpenApi\Attributes as OA;

class TranslationValueController extends Controller
{
    public function __construct(
        private readonly TranslationValueService $translationValueService,
    ) {}

    #[OA\Get(
        path: '/api/translations',
        operationId: 'translationsIndex',
        description: 'Search and paginate translation values (joined key + locale).',
        tags: [OpenApiTags::TRANSLATIONS],
        parameters: [
            new OA\Parameter(name: 'locale', in: 'query', required: false, schema: new OA\Schema(type: 'string', maxLength: 16)),
            new OA\Parameter(name: 'locale_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'tag', in: 'query', required: false, schema: new OA\Schema(type: 'string', maxLength: 64)),
            new OA\Parameter(name: 'tag_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'key', in: 'query', required: false, schema: new OA\Schema(type: 'string', maxLength: 255)),
            new OA\Parameter(name: 'content', in: 'query', required: false, schema: new OA\Schema(type: 'string', maxLength: 5000)),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', minimum: 1)),
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', minimum: 1)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Paginated list', content: new OA\JsonContent(ref: OpenApiSchemaRef::TRANSLATIONS_PAGINATED)),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: OpenApiSchemaRef::HTTP_VALIDATION_ERROR)),
        ]
    )]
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

    #[OA\Post(
        path: '/api/translations',
        operationId: 'translationsStore',
        tags: [OpenApiTags::TRANSLATIONS],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['locale_id', 'translation_key_id', 'value'],
                properties: [
                    new OA\Property(property: 'locale_id', type: 'integer', example: 1),
                    new OA\Property(property: 'translation_key_id', type: 'integer', example: 1),
                    new OA\Property(property: 'value', type: 'string', example: 'Hello'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Created', content: new OA\JsonContent(ref: OpenApiSchemaRef::TRANSLATION_VALUE_RESOURCE)),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: OpenApiSchemaRef::HTTP_VALIDATION_ERROR)),
        ]
    )]
    public function store(TranslationValueRequest $request): JsonResponse
    {
        $row = $this->translationValueService->upsert(
            TranslationDto::fromArray($request->validated())
        )->load(['translationKey', 'locale']);

        return (new TranslationValueResource($row))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    #[OA\Get(
        path: '/api/translations/{translation}',
        operationId: 'translationsShow',
        tags: [OpenApiTags::TRANSLATIONS],
        parameters: [
            new OA\Parameter(name: 'translation', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Translation row', content: new OA\JsonContent(ref: OpenApiSchemaRef::TRANSLATION_VALUE_RESOURCE)),
            new OA\Response(response: 404, description: 'Not found'),
        ]
    )]
    public function show(int $translation): JsonResponse
    {
        $model = $this->translationValueService->find($translation);
        abort_if($model === null, Response::HTTP_NOT_FOUND);
        $model->load(['translationKey', 'locale']);

        return (new TranslationValueResource($model))->response();
    }

    #[OA\Put(
        path: '/api/translations/{translation}',
        operationId: 'translationsUpdate',
        tags: [OpenApiTags::TRANSLATIONS],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'translation', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['value'],
                properties: [
                    new OA\Property(property: 'value', type: 'string'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Updated', content: new OA\JsonContent(ref: OpenApiSchemaRef::TRANSLATION_VALUE_RESOURCE)),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Not found'),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: OpenApiSchemaRef::HTTP_VALIDATION_ERROR)),
        ]
    )]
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

    #[OA\Delete(
        path: '/api/translations/{translation}',
        operationId: 'translationsDestroy',
        tags: [OpenApiTags::TRANSLATIONS],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'translation', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'No content'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Not found'),
        ]
    )]
    public function destroy(int $translation): Response
    {
        $existing = $this->translationValueService->find($translation);
        abort_if($existing === null, Response::HTTP_NOT_FOUND);

        $this->translationValueService->delete($translation);

        return response()->noContent();
    }
}
