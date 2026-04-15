<?php

namespace App\DTOs;

use App\Models\Translation;

/**
 * Payload for creating or updating a localized {check Translation} value.
 */
readonly class TranslationDto
{
    public function __construct(
        public int $translationKeyId,
        public int $localeId,
        public string $value,
    ) {}

    /**
     * @param  array{translation_key_id: int, locale_id: int, value: string}  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            translationKeyId: (int) $data['translation_key_id'],
            localeId: (int) $data['locale_id'],
            value: $data['value'],
        );
    }

    /**
     * @return array{translation_key_id: int, locale_id: int, value: string}
     */
    public function toArray(): array
    {
        return [
            'translation_key_id' => $this->translationKeyId,
            'locale_id' => $this->localeId,
            'value' => $this->value,
        ];
    }
}
