<?php

namespace App\Http\Controllers\Api;

use App\DTOs\TagDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\TagRequest;
use App\Http\Resources\TagResource;
use App\OpenApi\OpenApiSchemaRef;
use App\OpenApi\OpenApiTags;
use App\Services\TagService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class TagController extends Controller
{
    public function __construct(
        private readonly TagService $tagService,
    ) {}

    #[OA\Get(
        path: '/api/tags',
        operationId: 'tagsIndex',
        tags: [OpenApiTags::TAGS],
        responses: [
            new OA\Response(response: 200, description: 'List of tags', content: new OA\JsonContent(ref: OpenApiSchemaRef::TAG_COLLECTION)),
        ]
    )]
    public function index(): JsonResponse
    {
        return TagResource::collection($this->tagService->list())->response();
    }

    #[OA\Post(
        path: '/api/tags',
        operationId: 'tagsStore',
        tags: [OpenApiTags::TAGS],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', maxLength: 64, example: 'mobile'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Created', content: new OA\JsonContent(ref: OpenApiSchemaRef::TAG_RESOURCE)),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: OpenApiSchemaRef::HTTP_VALIDATION_ERROR)),
        ]
    )]
    public function store(TagRequest $request): JsonResponse
    {
        $tag = $this->tagService->create(TagDto::fromArray($request->validated()));

        return (new TagResource($tag))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    #[OA\Get(
        path: '/api/tags/{tag}',
        operationId: 'tagsShow',
        tags: [OpenApiTags::TAGS],
        parameters: [
            new OA\Parameter(name: 'tag', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Tag', content: new OA\JsonContent(ref: OpenApiSchemaRef::TAG_RESOURCE)),
            new OA\Response(response: 404, description: 'Not found'),
        ]
    )]
    public function show(int $tag): JsonResponse
    {
        $model = $this->tagService->find($tag);
        abort_if($model === null, Response::HTTP_NOT_FOUND);

        return (new TagResource($model))->response();
    }

    #[OA\Put(
        path: '/api/tags/{tag}',
        operationId: 'tagsUpdate',
        tags: [OpenApiTags::TAGS],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'tag', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'name', type: 'string', maxLength: 64),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Updated', content: new OA\JsonContent(ref: OpenApiSchemaRef::TAG_RESOURCE)),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Not found'),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: OpenApiSchemaRef::HTTP_VALIDATION_ERROR)),
        ]
    )]
    public function update(TagRequest $request, int $tag): JsonResponse
    {
        $existing = $this->tagService->find($tag);
        abort_if($existing === null, Response::HTTP_NOT_FOUND);

        $patch = $request->validated();
        $dto = TagDto::fromArray([
            'name' => $patch['name'] ?? $existing->name,
        ]);

        $updated = $this->tagService->update($tag, $dto);

        return (new TagResource($updated))->response();
    }

    #[OA\Delete(
        path: '/api/tags/{tag}',
        operationId: 'tagsDestroy',
        tags: [OpenApiTags::TAGS],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'tag', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'No content'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Not found'),
        ]
    )]
    public function destroy(int $tag): Response
    {
        $existing = $this->tagService->find($tag);
        abort_if($existing === null, Response::HTTP_NOT_FOUND);

        $this->tagService->delete($tag);

        return response()->noContent();
    }
}
