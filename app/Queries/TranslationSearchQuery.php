<?php

namespace App\Queries;

use App\DTOs\TranslationSearchCriteria;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;

/**
 * Search with joins / subqueries instead of deep whereHas trees where possible,
 * plus lean eager loads to cut payload and query size at scale.
 */
final class TranslationSearchQuery
{
    public function __construct(
        private readonly TranslationSearchCriteria $criteria,
    ) {}

    /**
     * @param  Builder<Model>  $query
     * @return Builder<Model>
     */
    public function apply(Builder $query): Builder
    {
        $query->with([
            'translationKey' => fn (Relation $relation) => $relation->select('translation_keys.id', 'translation_keys.key', 'translation_keys.description'),
            'locale' => fn (Relation $relation) => $relation->select('locales.id', 'locales.code', 'locales.name', 'locales.is_active'),
        ]);

        if (! $this->criteria->hasFilters()) {
            return $query->orderBy('translations.id');
        }

        $query->select('translations.*');

        $needsTranslationKeysJoin = ($this->criteria->keyPartial !== null && $this->criteria->keyPartial !== '');

        if ($needsTranslationKeysJoin) {
            $query->join('translation_keys', 'translations.translation_key_id', '=', 'translation_keys.id');
        }

        if ($this->criteria->localeCode !== null && $this->criteria->localeCode !== '') {
            $query->join('locales', 'translations.locale_id', '=', 'locales.id')
                ->where('locales.code', $this->criteria->localeCode);
        }

        if ($this->criteria->localeId !== null) {
            $query->where('translations.locale_id', $this->criteria->localeId);
        }

        if ($this->criteria->tagId !== null) {
            $tagId = $this->criteria->tagId;
            $query->whereIn('translations.translation_key_id', function ($q) use ($tagId) {
                $q->from('translation_tag')
                    ->where('tag_id', $tagId)
                    ->select('translation_key_id');
            });
        } elseif ($this->criteria->tagName !== null && $this->criteria->tagName !== '') {
            $name = $this->criteria->tagName;
            $query->whereIn('translations.translation_key_id', function ($q) use ($name) {
                $q->from('translation_tag')
                    ->join('tags', 'translation_tag.tag_id', '=', 'tags.id')
                    ->where('tags.name', $name)
                    ->select('translation_tag.translation_key_id');
            });
        }

        if ($this->criteria->keyPartial !== null && $this->criteria->keyPartial !== '') {
            $needle = $this->criteria->keyPartial;
            $query->where('translation_keys.key', 'like', '%'.$needle.'%');
        }

        if ($this->criteria->contentPartial !== null && $this->criteria->contentPartial !== '') {
            $needle = $this->criteria->contentPartial;
            $query->where('translations.value', 'like', '%'.$needle.'%');
        }

        return $query->orderBy('translations.id');
    }
}
