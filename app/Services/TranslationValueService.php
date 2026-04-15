<?php

namespace App\Services;

use App\Contracts\TranslationRepositoryInterface;
use App\DTOs\TranslationDto;
use App\DTOs\TranslationSearchCriteria;
use App\Models\Translation;
use App\Support\TranslationExportCache;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Application layer for localized string values (`translations` table).
 */
final class TranslationValueService
{
    public function __construct(
        private readonly TranslationRepositoryInterface $translations,
    ) {}

    public function upsert(TranslationDto $dto): Translation
    {
        $row = DB::transaction(fn () => $this->translations->upsertValue($dto->toArray()));
        TranslationExportCache::forgetAll();

        return $row;
    }

    public function updateValue(int $id, string $value): Translation
    {
        $row = DB::transaction(fn () => $this->translations->update($id, ['value' => $value]));
        TranslationExportCache::forgetAll();

        return $row;
    }

    public function delete(int $id): bool
    {
        $deleted = DB::transaction(fn () => $this->translations->delete($id));
        TranslationExportCache::forgetAll();

        return $deleted;
    }

    public function find(int $id): ?Translation
    {
        $row = $this->translations->findById($id);

        return $row instanceof Translation ? $row : null;
    }

    public function findByKeyAndLocale(int $translationKeyId, int $localeId): ?Translation
    {
        return $this->translations->findByKeyAndLocale($translationKeyId, $localeId);
    }

    /**
     * @return Collection<int, Translation>
     */
    public function list(): Collection
    {
        return $this->translations->all();
    }

    /**
     * @return LengthAwarePaginator<int, Translation>
     */
    public function searchPaginated(TranslationSearchCriteria $criteria, int $perPage): LengthAwarePaginator
    {
        return $this->translations->searchPaginated($criteria, $perPage);
    }
}
