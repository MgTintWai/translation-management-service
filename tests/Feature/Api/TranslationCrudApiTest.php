<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TranslationCrudApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_mutating_requests_require_authentication(): void
    {
        $this->postJson('/api/locales', [
            'code' => 'en',
            'name' => 'English',
            'is_active' => true,
        ])->assertUnauthorized();
    }

    public function test_locale_crud_flow(): void
    {
        $this->actingAsApiUser();

        $create = $this->postJson('/api/locales', [
            'code' => 'en',
            'name' => 'English',
            'is_active' => true,
        ]);
        $create->assertCreated();
        $id = $create->json('data.id');

        $this->getJson("/api/locales/{$id}")->assertOk()->assertJsonPath('data.code', 'en');

        $this->putJson("/api/locales/{$id}", [
            'name' => 'English (US)',
        ])->assertOk()->assertJsonPath('data.name', 'English (US)');

        $this->deleteJson("/api/locales/{$id}")->assertNoContent();
    }

    public function test_translation_key_tags_sync_and_value(): void
    {
        $this->actingAsApiUser();

        $this->postJson('/api/locales', ['code' => 'en', 'name' => 'English', 'is_active' => true]);
        $loc = $this->getJson('/api/locales')->json('data.0.id');

        $this->postJson('/api/tags', ['name' => 'mobile'])->assertCreated();
        $this->postJson('/api/tags', ['name' => 'web'])->assertCreated();
        $this->getJson('/api/tags');
        $tagMobile = collect($this->getJson('/api/tags')->json('data'))->firstWhere('name', 'mobile')['id'];
        $tagWeb = collect($this->getJson('/api/tags')->json('data'))->firstWhere('name', 'web')['id'];

        $keyRes = $this->postJson('/api/translation-keys', [
            'key' => 'app.title',
            'description' => 'Test',
        ]);
        $keyRes->assertCreated();
        $keyId = $keyRes->json('data.id');

        $this->putJson("/api/translation-keys/{$keyId}/tags", [
            'tag_ids' => [$tagMobile, $tagWeb],
        ])->assertOk()->assertJsonCount(2, 'data.tags');

        $this->postJson('/api/translations', [
            'translation_key_id' => $keyId,
            'locale_id' => $loc,
            'value' => 'Hello',
        ])->assertCreated()->assertJsonPath('data.value', 'Hello');

        $this->assertDatabaseHas('translations', [
            'translation_key_id' => $keyId,
            'locale_id' => $loc,
            'value' => 'Hello',
        ]);
    }

    public function test_translation_keys_index_is_paginated(): void
    {
        $this->actingAsApiUser();

        $this->postJson('/api/translation-keys', ['key' => 'paginate.one', 'description' => null])->assertCreated();
        $this->postJson('/api/translation-keys', ['key' => 'paginate.two', 'description' => null])->assertCreated();

        $response = $this->getJson('/api/translation-keys?per_page=1&page=1');
        $response->assertOk();
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('meta.per_page', 1);
        $response->assertJsonPath('meta.current_page', 1);
    }
}
