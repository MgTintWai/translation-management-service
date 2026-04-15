<?php

namespace App\DTOs;

/**
 * Replaces tag associations for a translation key (`translation_tag` pivot).
 *
 * @phpstan-type TagIdList list<int>
 */
readonly class TranslationTagsSyncDto
{
    /**
     * @param  TagIdList  $tagIds
     */
    public function __construct(
        public int $translationKeyId,
        public array $tagIds,
    ) {}

    /**
     * @param  array{translation_key_id: int, tag_ids: list<int>|array<int, int>}  $data
     */
    public static function fromArray(array $data): self
    {
        $ids = array_map(intval(...), $data['tag_ids']);

        return new self(
            translationKeyId: (int) $data['translation_key_id'],
            tagIds: array_values(array_unique($ids)),
        );
    }

    /**
     * @return array{translation_key_id: int, tag_ids: list<int>}
     */
    public function toArray(): array
    {
        return [
            'translation_key_id' => $this->translationKeyId,
            'tag_ids' => $this->tagIds,
        ];
    }
}
