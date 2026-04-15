<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    protected $fillable = [
        'name',
    ];

    /**
     * Context tags apply to logical keys (shared across locales).
     *
     * @return BelongsToMany<TranslationKey, $this>
     */
    public function translationKeys(): BelongsToMany
    {
        return $this->belongsToMany(TranslationKey::class, 'translation_tag')
            ->withTimestamps();
    }
}
