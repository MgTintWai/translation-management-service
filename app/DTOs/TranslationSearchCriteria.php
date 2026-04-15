<?php

namespace App\DTOs;

/**
 * Filter set for listing/searching translation rows (query string → repository).
 */
readonly class TranslationSearchCriteria
{
    public function __construct(
        public ?string $localeCode = null,
        public ?int $localeId = null,
        public ?string $tagName = null,
        public ?int $tagId = null,
        public ?string $keyPartial = null,
        public ?string $contentPartial = null,
    ) {}

    /**
     * @param  array{
     *     locale?: string|null,
     *     locale_id?: int|null,
     *     tag?: string|null,
     *     tag_id?: int|null,
     *     key?: string|null,
     *     content?: string|null
     * }  $data
     */
    public static function fromValidated(array $data): self
    {
        return new self(
            localeCode: $data['locale'] ?? null,
            localeId: isset($data['locale_id']) ? (int) $data['locale_id'] : null,
            tagName: $data['tag'] ?? null,
            tagId: isset($data['tag_id']) ? (int) $data['tag_id'] : null,
            keyPartial: $data['key'] ?? null,
            contentPartial: $data['content'] ?? null,
        );
    }

    public function hasFilters(): bool
    {
        return $this->localeId !== null
            || ($this->localeCode !== null && $this->localeCode !== '')
            || $this->tagId !== null
            || ($this->tagName !== null && $this->tagName !== '')
            || ($this->keyPartial !== null && $this->keyPartial !== '')
            || ($this->contentPartial !== null && $this->contentPartial !== '');
    }
}
