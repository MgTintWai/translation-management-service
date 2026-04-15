<?php

namespace Tests\Unit;

use App\Contracts\LocaleRepositoryInterface;
use App\Contracts\TagRepositoryInterface;
use App\Contracts\TranslationKeyRepositoryInterface;
use App\Contracts\TranslationRepositoryInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TranslationRepositoriesTest extends TestCase
{
    use RefreshDatabase;

    public function test_locale_find_by_code_and_active_scope(): void
    {
        $locales = $this->app->make(LocaleRepositoryInterface::class);
        $locales->create(['code' => 'en', 'name' => 'English', 'is_active' => true]);
        $locales->create(['code' => 'fr', 'name' => 'Français', 'is_active' => false]);

        $this->assertSame('en', $locales->findByCode('en')?->code);
        $this->assertCount(1, $locales->allActive());
    }

    public function test_translation_upsert_and_find(): void
    {
        $locale = $this->app->make(LocaleRepositoryInterface::class)
            ->create(['code' => 'en', 'name' => 'English', 'is_active' => true]);

        $key = $this->app->make(TranslationKeyRepositoryInterface::class)
            ->create(['key' => 'greeting', 'description' => null]);

        $translations = $this->app->make(TranslationRepositoryInterface::class);

        $first = $translations->upsertValue([
            'translation_key_id' => $key->id,
            'locale_id' => $locale->id,
            'value' => 'Hello',
        ]);
        $second = $translations->upsertValue([
            'translation_key_id' => $key->id,
            'locale_id' => $locale->id,
            'value' => 'Hi',
        ]);

        $this->assertTrue($first->is($second));
        $this->assertSame('Hi', $second->fresh()->value);
        $this->assertNotNull($translations->findByKeyAndLocale($key->id, $locale->id));
    }

    public function test_sync_tags_on_key(): void
    {
        $keys = $this->app->make(TranslationKeyRepositoryInterface::class);
        $tags = $this->app->make(TagRepositoryInterface::class);

        $key = $keys->create(['key' => 'k1', 'description' => null]);
        $mobile = $tags->create(['name' => 'mobile']);
        $web = $tags->create(['name' => 'web']);

        $keys->syncTags($key->id, [$mobile->id, $web->id]);

        $this->assertCount(2, $key->fresh()->tags);
    }
}
