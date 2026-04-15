<?php

namespace App\Support;

use App\Models\Locale;

/**
 * Canonical en/fr/es defaults for local dev, seeders, and load-test bootstrap.
 * One place so seeders and artisan commands stay aligned.
 */
final class DefaultLocales
{
    /**
     * @return array<string, string> locale code => display name
     */
    public static function definitions(): array
    {
        return [
            'en' => 'English',
            'fr' => 'French',
            'es' => 'Spanish',
        ];
    }

    /**
     * Idempotent: upsert baseline locales (same as LocaleSeeder).
     */
    public static function sync(): void
    {
        foreach (self::definitions() as $code => $name) {
            Locale::query()->updateOrCreate(
                ['code' => $code],
                ['name' => $name, 'is_active' => true]
            );
        }
    }
}