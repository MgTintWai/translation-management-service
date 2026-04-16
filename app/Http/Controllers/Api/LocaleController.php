<?php

namespace App\Http\Controllers\Api;

use App\DTOs\LocaleDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LocaleRequest;
use App\Http\Resources\LocaleResource;
use App\OpenApi\OpenApiSchemaRef;
use App\OpenApi\OpenApiTags;
use App\Services\LocaleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class LocaleController extends Controller
{
    public function __construct(
        private readonly LocaleService $localeService,
    ) {}

    #[OA\Get(
        path: '/api/locales',
        operationId: 'localesIndex',
        tags: [OpenApiTags::LOCALES],
        responses: [
            new OA\Response(response: 200, description: 'List of locales', content: new OA\JsonContent(ref: OpenApiSchemaRef::LOCALE_COLLECTION)),
        ]
    )]
    public function index(): JsonResponse
    {
        return LocaleResource::collection($this->localeService->list())->response();
    }

    #[OA\Post(
        path: '/api/locales',
        operationId: 'localesStore',
        tags: [OpenApiTags::LOCALES],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['code'],
                properties: [
                    new OA\Property(property: 'code', type: 'string', maxLength: 16, example: 'en'),
                    new OA\Property(property: 'name', type: 'string', nullable: true),
                    new OA\Property(property: 'is_active', type: 'boolean'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Created', content: new OA\JsonContent(ref: OpenApiSchemaRef::LOCALE_RESOURCE)),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: OpenApiSchemaRef::HTTP_VALIDATION_ERROR)),
        ]
    )]
    public function store(LocaleRequest $request): JsonResponse
    {
        $locale = $this->localeService->create(LocaleDto::fromArray($request->validated()));

        return (new LocaleResource($locale))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    #[OA\Get(
        path: '/api/locales/{locale}',
        operationId: 'localesShow',
        tags: [OpenApiTags::LOCALES],
        parameters: [
            new OA\Parameter(name: 'locale', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Locale', content: new OA\JsonContent(ref: OpenApiSchemaRef::LOCALE_RESOURCE)),
            new OA\Response(response: 404, description: 'Not found'),
        ]
    )]
    public function show(int $locale): JsonResponse
    {
        $model = $this->localeService->find($locale);
        abort_if($model === null, Response::HTTP_NOT_FOUND);

        return (new LocaleResource($model))->response();
    }

    #[OA\Put(
        path: '/api/locales/{locale}',
        operationId: 'localesUpdate',
        tags: [OpenApiTags::LOCALES],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'locale', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'code', type: 'string', maxLength: 16),
                    new OA\Property(property: 'name', type: 'string', nullable: true),
                    new OA\Property(property: 'is_active', type: 'boolean'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Updated', content: new OA\JsonContent(ref: OpenApiSchemaRef::LOCALE_RESOURCE)),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Not found'),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: OpenApiSchemaRef::HTTP_VALIDATION_ERROR)),
        ]
    )]
    public function update(LocaleRequest $request, int $locale): JsonResponse
    {
        $existing = $this->localeService->find($locale);
        abort_if($existing === null, Response::HTTP_NOT_FOUND);

        $patch = $request->validated();
        $dto = LocaleDto::fromArray([
            'code' => $patch['code'] ?? $existing->code,
            'name' => array_key_exists('name', $patch) ? $patch['name'] : $existing->name,
            'is_active' => $patch['is_active'] ?? $existing->is_active,
        ]);

        $updated = $this->localeService->update($locale, $dto);

        return (new LocaleResource($updated))->response();
    }

    #[OA\Delete(
        path: '/api/locales/{locale}',
        operationId: 'localesDestroy',
        tags: [OpenApiTags::LOCALES],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'locale', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'No content'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Not found'),
        ]
    )]
    public function destroy(int $locale): Response
    {
        $existing = $this->localeService->find($locale);
        abort_if($existing === null, Response::HTTP_NOT_FOUND);

        $this->localeService->delete($locale);

        return response()->noContent();
    }
}
