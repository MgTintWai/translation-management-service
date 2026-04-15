<?php

namespace App\Contracts;

use App\DTOs\TranslationSearchCriteria;
use App\Models\Translation;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TranslationRepositoryInterface extends BaseInterface
{
    public function findByKeyAndLocale(int $translationKeyId, int $localeId): ?Translation;

    /**
     * Insert or update the value for a (translation_key, locale) pair (uses DB unique index).
     *
     * @param  array{translation_key_id: int, locale_id: int, value: string}  $data
     */
    public function upsertValue(array $data): Translation;

    /**
     * @return LengthAwarePaginator<int, Translation>
     */
    public function searchPaginated(TranslationSearchCriteria $criteria, int $perPage): LengthAwarePaginator;
}
