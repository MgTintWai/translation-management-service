<?php

namespace App\DTOs;

use App\Models\Locale;

/**
 * Payload for creating or updating a {check Locale}.
 */
readonly class LocaleDto
{
    public function __construct(
        public string $code,
        public ?string $name = null,
        public bool $isActive = true,
    ) {}

    /**
     * @param  array{code: string, name?: string|null, is_active?: bool}  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            code: $data['code'],
            name: $data['name'] ?? null,
            isActive: $data['is_active'] ?? true,
        );
    }

    /**
     * @return array{code: string, name: string|null, is_active: bool}
     */
    public function toArray(): array
    {
        return [
            'code' => $this->code,
            'name' => $this->name,
            'is_active' => $this->isActive,
        ];
    }
}
