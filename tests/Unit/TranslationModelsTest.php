<?php

namespace Tests\Unit;

use App\Models\Locale;
use App\Models\Tag;
use App\Models\Translation;
use App\Models\TranslationKey;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TranslationModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_relationships_resolve(): void
    {
        $locale = Locale::query()->create([
            'code' => 'en',
            'name' => 'English',
            'is_active' => true,
        ]);
        $tag = Tag::query()->create(['name' => 'mobile']);
        $key = TranslationKey::query()->create([
            'key' => 'app.welcome',
            'description' => null,
        ]);
        $key->tags()->attach($tag->id);

        $row = Translation::query()->create([
            'translation_key_id' => $key->id,
            'locale_id' => $locale->id,
            'value' => 'Hello',
        ]);

        $row->load(['translationKey.tags', 'locale']);

        $this->assertTrue($row->translationKey->is($key));
        $this->assertTrue($row->locale->is($locale));
        $this->assertTrue($key->fresh()->tags->first()->is($tag));
        $this->assertCount(1, $locale->translations);
        $this->assertCount(1, $key->translations);
    }
}
