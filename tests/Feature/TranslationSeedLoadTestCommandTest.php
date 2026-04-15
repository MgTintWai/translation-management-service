<?php

namespace Tests\Feature;

use App\Models\Locale;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TranslationSeedLoadTestCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_inserts_expected_translation_rows(): void
    {
        foreach (['en', 'fr', 'es'] as $code) {
            Locale::query()->create([
                'code' => $code,
                'name' => $code,
                'is_active' => true,
            ]);
        }

        $this->artisan('translations:seed-load-test', [
            '--count' => 30,
            '--chunk' => 100,
            '--key-batch' => 10,
        ])->assertSuccessful();

        $this->assertSame(30, (int) DB::table('translations')->count());
        $this->assertSame(10, (int) DB::table('translation_keys')->where('key', 'like', '__loadtest.%')->count());
    }

    public function test_command_bootstraps_default_locales_when_table_is_empty(): void
    {
        $this->assertSame(0, Locale::query()->count());

        $this->artisan('translations:seed-load-test', [
            '--count' => 9,
            '--chunk' => 100,
            '--key-batch' => 10,
        ])->assertSuccessful();

        $this->assertSame(3, Locale::query()->where('is_active', true)->count());
        $this->assertSame(9, (int) DB::table('translations')->count());
    }
}
