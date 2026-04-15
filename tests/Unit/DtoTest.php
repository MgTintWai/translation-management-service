<?php

namespace Tests\Unit;

use App\DTOs\LocaleDto;
use App\DTOs\TagDto;
use App\DTOs\TranslationDto;
use App\DTOs\TranslationKeyDto;
use App\DTOs\TranslationTagsSyncDto;
use PHPUnit\Framework\TestCase;

class DtoTest extends TestCase
{
    public function test_locale_dto_round_trip(): void
    {
        $dto = LocaleDto::fromArray([
            'code' => 'en',
            'name' => 'English',
            'is_active' => false,
        ]);
        $this->assertSame([
            'code' => 'en',
            'name' => 'English',
            'is_active' => false,
        ], $dto->toArray());
    }

    public function test_translation_tags_sync_dto_deduplicates_ids(): void
    {
        $dto = TranslationTagsSyncDto::fromArray([
            'translation_key_id' => 1,
            'tag_ids' => [3, 3, 2],
        ]);

        $this->assertSame([3, 2], $dto->tagIds);
    }

    public function test_translation_dto_round_trip(): void
    {
        $dto = TranslationDto::fromArray([
            'translation_key_id' => 5,
            'locale_id' => 1,
            'value' => 'Hello',
        ]);
        $this->assertSame([
            'translation_key_id' => 5,
            'locale_id' => 1,
            'value' => 'Hello',
        ], $dto->toArray());
    }

    public function test_tag_and_key_dtos(): void
    {
        $this->assertSame(['name' => 'web'], TagDto::fromArray(['name' => 'web'])->toArray());
        $this->assertSame(
            ['key' => 'a.b', 'description' => null],
            TranslationKeyDto::fromArray(['key' => 'a.b'])->toArray()
        );
    }
}
