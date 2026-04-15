<?php

namespace Tests\Feature\Api;

use App\Support\TranslationExportCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class TranslationExportApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_export_returns_nested_json_and_invalidates_cache_on_update(): void
    {
        Cache::flush();

        $this->actingAsApiUser();

        $this->postJson('/api/locales', ['code' => 'en', 'name' => 'English', 'is_active' => true]);
        $localeId = $this->getJson('/api/locales')->json('data.0.id');

        $keyId = $this->postJson('/api/translation-keys', [
            'key' => 'app.greet',
            'description' => null,
        ])->json('data.id');

        $this->postJson('/api/translations', [
            'translation_key_id' => $keyId,
            'locale_id' => $localeId,
            'value' => 'Hello',
        ])->assertCreated();

        $first = $this->getJson('/api/translations/export');
        $first->assertOk();
        $this->assertSame('Hello', $first->json('en')['app.greet'] ?? null);

        $this->assertNotNull(Cache::get(TranslationExportCache::key(null)));

        $translationId = $this->getJson('/api/translations?per_page=10')->json('data.0.id');
        $this->patchJson("/api/translations/{$translationId}", ['value' => 'Hi there'])->assertOk();

        $second = $this->getJson('/api/translations/export');
        $second->assertOk();
        $this->assertSame('Hi there', $second->json('en')['app.greet'] ?? null);
    }

    public function test_export_single_locale_query(): void
    {
        $this->actingAsApiUser();

        $this->postJson('/api/locales', ['code' => 'en', 'name' => 'English', 'is_active' => true]);
        $localeId = $this->getJson('/api/locales')->json('data.0.id');
        $keyId = $this->postJson('/api/translation-keys', ['key' => 'x', 'description' => null])->json('data.id');
        $this->postJson('/api/translations', [
            'translation_key_id' => $keyId,
            'locale_id' => $localeId,
            'value' => 'v',
        ]);

        $res = $this->getJson('/api/translations/export?locale=en');
        $res->assertOk();
        $this->assertSame('v', $res->json('en')['x'] ?? null);
    }

    public function test_export_sets_cache_control_when_http_max_age_configured(): void
    {
        Config::set('translation.export_http_max_age', 120);
        Config::set('translation.export_http_s_maxage', 0);

        $res = $this->getJson('/api/translations/export');
        $res->assertOk();

        $cacheControl = (string) $res->headers->get('Cache-Control');
        $this->assertStringContainsString('public', $cacheControl);
        $this->assertStringContainsString('max-age=120', $cacheControl);
        $this->assertStringContainsString('s-maxage=120', $cacheControl);
    }
}
