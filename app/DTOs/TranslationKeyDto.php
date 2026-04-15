<?php

namespace App\DTOs;

use App\Models\TranslationKey;

/**
 * Payload for creating or updating a {check TranslationKey}.
 */
readonly class TranslationKeyDto
{
    public function __construct(
        public string $key,
        public ?string $description = null,
    ) {}

    /**
     * @param  array{key: string, description?: string|null}  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            key: $data['key'],
            description: $data['description'] ?? null,
        );
    }

    /**
     * @return array{key: string, description: string|null}
     */
    public function toArray(): array
    {
        return [
            'key' => $this->key,
            'description' => $this->description,
        ];
    }
}
