<?php

namespace App\Services;

use App\Contracts\TranslationKeyRepositoryInterface;
use App\DTOs\TranslationKeyDto;
use App\DTOs\TranslationTagsSyncDto;
use App\Models\TranslationKey;
use App\Support\TranslationExportCache;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

final class TranslationKeyService
{
    public function __construct(
        private readonly TranslationKeyRepositoryInterface $translationKeys,
    ) {}

    public function create(TranslationKeyDto $dto): TranslationKey
    {
        $key = DB::transaction(fn () => $this->translationKeys->create($dto->toArray()));
        TranslationExportCache::forgetAll();

        return $key;
    }

    public function update(int $id, TranslationKeyDto $dto): TranslationKey
    {
        $key = DB::transaction(fn () => $this->translationKeys->update($id, $dto->toArray()));
        TranslationExportCache::forgetAll();

        return $key;
    }

    public function delete(int $id): bool
    {
        $deleted = DB::transaction(fn () => $this->translationKeys->delete($id));
        TranslationExportCache::forgetAll();

        return $deleted;
    }

    public function find(int $id): ?TranslationKey
    {
        $row = $this->translationKeys->findById($id);

        return $row instanceof TranslationKey ? $row : null;
    }

    public function findByKey(string $key): ?TranslationKey
    {
        return $this->translationKeys->findByKey($key);
    }

    /**
     * @return Collection<int, TranslationKey>
     */
    public function list(): Collection
    {
        return $this->translationKeys->all();
    }

    /**
     * @return LengthAwarePaginator<int, TranslationKey>
     */
    public function listPaginated(int $perPage): LengthAwarePaginator
    {
        return $this->translationKeys->paginateWithTags($perPage);
    }

    public function syncTags(TranslationTagsSyncDto $dto): void
    {
        DB::transaction(function () use ($dto): void {
            $this->translationKeys->syncTags($dto->translationKeyId, $dto->tagIds);
        });
    }
}
