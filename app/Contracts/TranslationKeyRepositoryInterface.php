<?php

namespace App\Contracts;

use App\Models\TranslationKey;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TranslationKeyRepositoryInterface extends BaseInterface
{
    public function findByKey(string $key): ?TranslationKey;

    /**
     * @return LengthAwarePaginator<int, TranslationKey>
     */
    public function paginateWithTags(int $perPage): LengthAwarePaginator;

    /**
     * Replace pivot rows for the `translation_tag` table.
     *
     * @param  list<int>  $tagIds
     */
    public function syncTags(int $translationKeyId, array $tagIds): void;
}
