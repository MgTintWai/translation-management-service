<?php

namespace App\Http\Controllers\Api;

use App\DTOs\LocaleDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LocaleRequest;
use App\Http\Resources\LocaleResource;
use App\Services\LocaleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class LocaleController extends Controller
{
    public function __construct(
        private readonly LocaleService $localeService,
    ) {}

    public function index(): JsonResponse
    {
        return LocaleResource::collection($this->localeService->list())->response();
    }

    public function store(LocaleRequest $request): JsonResponse
    {
        $locale = $this->localeService->create(LocaleDto::fromArray($request->validated()));

        return (new LocaleResource($locale))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(int $locale): JsonResponse
    {
        $model = $this->localeService->find($locale);
        abort_if($model === null, Response::HTTP_NOT_FOUND);

        return (new LocaleResource($model))->response();
    }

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

    public function destroy(int $locale): Response
    {
        $existing = $this->localeService->find($locale);
        abort_if($existing === null, Response::HTTP_NOT_FOUND);

        $this->localeService->delete($locale);

        return response()->noContent();
    }
}
