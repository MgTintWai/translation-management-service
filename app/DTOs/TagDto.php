<?php

namespace App\DTOs;

use App\Models\Tag;

/**
 * Payload for creating or updating a {check Tag}.
 */
readonly class TagDto
{
    public function __construct(
        public string $name,
    ) {}

    /**
     * @param  array{name: string}  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
        );
    }

    /**
     * @return array{name: string}
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
        ];
    }
}
