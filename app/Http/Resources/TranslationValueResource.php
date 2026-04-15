<?php

namespace App\Http\Resources;

use App\Models\Translation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Localized string row (`translations` table).
 *
 * @mixin Translation
 */
class TranslationValueResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'translation_key_id' => $this->translation_key_id,
            'locale_id' => $this->locale_id,
            'value' => $this->value,
            'translation_key' => TranslationKeyResource::make($this->whenLoaded('translationKey')),
            'locale' => LocaleResource::make($this->whenLoaded('locale')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
