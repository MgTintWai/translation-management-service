<?php

namespace Database\Seeders;

use App\Models\Locale;
use Illuminate\Database\Seeder;

/**
 * Baseline locales for local dev and demos. Idempotent (safe to re-run).
 */
class LocaleSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'en' => 'English',
            'fr' => 'French',
            'es' => 'Spanish',
        ] as $code => $name) {
            Locale::query()->updateOrCreate(
                ['code' => $code],
                ['name' => $name, 'is_active' => true]
            );
        }
    }
}
