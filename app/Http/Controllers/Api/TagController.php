<?php

namespace App\Http\Controllers\Api;

use App\DTOs\TagDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\TagRequest;
use App\Http\Resources\TagResource;
use App\Services\TagService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class TagController extends Controller
{
    public function __construct(
        private readonly TagService $tagService,
    ) {}

    public function index(): JsonResponse
    {
        return TagResource::collection($this->tagService->list())->response();
    }

    public function store(TagRequest $request): JsonResponse
    {
        $tag = $this->tagService->create(TagDto::fromArray($request->validated()));

        return (new TagResource($tag))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(int $tag): JsonResponse
    {
        $model = $this->tagService->find($tag);
        abort_if($model === null, Response::HTTP_NOT_FOUND);

        return (new TagResource($model))->response();
    }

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

    public function destroy(int $tag): Response
    {
        $existing = $this->tagService->find($tag);
        abort_if($existing === null, Response::HTTP_NOT_FOUND);

        $this->tagService->delete($tag);

        return response()->noContent();
    }
}
