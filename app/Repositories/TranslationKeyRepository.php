<?php

namespace App\Repositories;

use App\Contracts\TranslationKeyRepositoryInterface;
use App\Models\TranslationKey;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TranslationKeyRepository extends BaseRepository implements TranslationKeyRepositoryInterface
{
    public function __construct(TranslationKey $translationKey)
    {
        parent::__construct($translationKey);
    }

    public function findByKey(string $key): ?TranslationKey
    {
        return $this->execute(
            fn () => $this->model->newQuery()->where('key', $key)->first(),
            'find translation key by key string'
        );
    }

    public function paginateWithTags(int $perPage): LengthAwarePaginator
    {
        return $this->execute(
            fn () => $this->model->newQuery()
                ->with([
                    'tags' => fn ($query) => $query->select('tags.id', 'tags.name'),
                ])
                ->orderBy('id')
                ->paginate($perPage),
            'paginate translation keys with tags'
        );
    }

    public function syncTags(int $translationKeyId, array $tagIds): void
    {
        $this->execute(function () use ($translationKeyId, $tagIds) {
            $model = $this->model->newQuery()->findOrFail($translationKeyId);
            $model->tags()->sync($tagIds);
        }, 'sync translation key tags');
    }
}
