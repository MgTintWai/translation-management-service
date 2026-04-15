<?php

namespace Tests\Unit;

use App\DTOs\LocaleDto;
use App\DTOs\TagDto;
use App\DTOs\TranslationDto;
use App\DTOs\TranslationKeyDto;
use App\DTOs\TranslationTagsSyncDto;
use App\Services\LocaleService;
use App\Services\TagService;
use App\Services\TranslationKeyService;
use App\Services\TranslationValueService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TranslationServicesTest extends TestCase
{
    use RefreshDatabase;

    public function test_locale_service_create_and_find_by_code(): void
    {
        $service = $this->app->make(LocaleService::class);
        $locale = $service->create(new LocaleDto(code: 'en', name: 'English', isActive: true));

        $this->assertSame('en', $service->findByCode('en')?->code);
        $this->assertTrue($locale->is($service->find($locale->id)));
    }

    public function test_translation_value_service_upserts_via_dto(): void
    {
        $locales = $this->app->make(LocaleService::class);
        $keys = $this->app->make(TranslationKeyService::class);
        $values = $this->app->make(TranslationValueService::class);

        $locale = $locales->create(new LocaleDto(code: 'en', name: 'English', isActive: true));
        $key = $keys->create(new TranslationKeyDto(key: 'hello', description: null));

        $row = $values->upsert(new TranslationDto(
            translationKeyId: $key->id,
            localeId: $locale->id,
            value: 'Hi'
        ));

        $this->assertSame('Hi', $row->value);
        $this->assertSame('Hi', $values->findByKeyAndLocale($key->id, $locale->id)?->value);
    }

    public function test_translation_key_service_sync_tags(): void
    {
        $tags = $this->app->make(TagService::class);
        $keys = $this->app->make(TranslationKeyService::class);

        $key = $keys->create(new TranslationKeyDto(key: 'k', description: null));
        $t1 = $tags->create(new TagDto(name: 'mobile'));
        $t2 = $tags->create(new TagDto(name: 'web'));

        $keys->syncTags(new TranslationTagsSyncDto($key->id, [$t1->id, $t2->id]));

        $this->assertCount(2, $key->fresh()->tags);
    }
}
