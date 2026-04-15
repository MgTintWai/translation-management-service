<?php

namespace App\Repositories;

use App\Contracts\TranslationRepositoryInterface;
use App\DTOs\TranslationSearchCriteria;
use App\Models\Translation;
use App\Queries\TranslationSearchQuery;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TranslationRepository extends BaseRepository implements TranslationRepositoryInterface
{
    public function __construct(Translation $translation)
    {
        parent::__construct($translation);
    }

    public function findByKeyAndLocale(int $translationKeyId, int $localeId): ?Translation
    {
        return $this->execute(
            fn () => $this->model->newQuery()
                ->where('translation_key_id', $translationKeyId)
                ->where('locale_id', $localeId)
                ->first(),
            'find translation by key and locale'
        );
    }

    public function upsertValue(array $data): Translation
    {
        return $this->execute(
            fn () => $this->model->newQuery()->updateOrCreate(
                [
                    'translation_key_id' => $data['translation_key_id'],
                    'locale_id' => $data['locale_id'],
                ],
                [
                    'value' => $data['value'],
                ]
            ),
            'upsert translation value'
        );
    }

    public function searchPaginated(TranslationSearchCriteria $criteria, int $perPage): LengthAwarePaginator
    {
        return $this->execute(
            fn () => (new TranslationSearchQuery($criteria))->apply($this->model->newQuery())->paginate($perPage),
            'search translations'
        );
    }
}
