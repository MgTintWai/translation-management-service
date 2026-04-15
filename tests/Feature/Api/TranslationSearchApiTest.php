<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TranslationSearchApiTest extends TestCase
{
    use RefreshDatabase;

    private function seedThreeTranslations(): array
    {
        $this->actingAsApiUser();

        $this->postJson('/api/locales', ['code' => 'en', 'name' => 'English', 'is_active' => true]);
        $this->postJson('/api/locales', ['code' => 'fr', 'name' => 'Français', 'is_active' => true]);
        $en = $this->getJson('/api/locales')->json('data.0.id');
        $fr = $this->getJson('/api/locales')->json('data.1.id');

        $this->postJson('/api/tags', ['name' => 'mobile']);
        $this->postJson('/api/tags', ['name' => 'web']);
        $tagMobile = collect($this->getJson('/api/tags')->json('data'))->firstWhere('name', 'mobile')['id'];

        $k1 = $this->postJson('/api/translation-keys', ['key' => 'a.alpha', 'description' => null])->json('data.id');
        $k2 = $this->postJson('/api/translation-keys', ['key' => 'b.beta', 'description' => null])->json('data.id');

        $this->putJson("/api/translation-keys/{$k1}/tags", ['tag_ids' => [$tagMobile]]);

        $this->postJson('/api/translations', [
            'translation_key_id' => $k1,
            'locale_id' => $en,
            'value' => 'Hello world',
        ]);
        $this->postJson('/api/translations', [
            'translation_key_id' => $k2,
            'locale_id' => $en,
            'value' => 'Other text',
        ]);
        $this->postJson('/api/translations', [
            'translation_key_id' => $k2,
            'locale_id' => $fr,
            'value' => 'Bonjour',
        ]);

        return compact('en', 'fr', 'tagMobile', 'k1', 'k2');
    }

    public function test_filters_by_locale_code_and_paginates(): void
    {
        $this->seedThreeTranslations();

        $response = $this->getJson('/api/translations?locale=en&per_page=10');

        $response->assertOk();
        $response->assertJsonPath('meta.per_page', 10);
        $this->assertCount(2, $response->json('data'));
    }

    public function test_filters_by_tag_name(): void
    {
        $this->seedThreeTranslations();

        $response = $this->getJson('/api/translations?tag=mobile');

        $response->assertOk();
        $this->assertCount(1, $response->json('data'));
        $this->assertStringContainsString('alpha', $response->json('data.0.translation_key.key'));
    }

    public function test_filters_by_key_and_content(): void
    {
        $this->seedThreeTranslations();

        $byKey = $this->getJson('/api/translations?key=beta');
        $byKey->assertOk();
        $this->assertCount(2, $byKey->json('data'));

        $byContent = $this->getJson('/api/translations?content=Bonjour');
        $byContent->assertOk();
        $this->assertCount(1, $byContent->json('data'));
    }
}
