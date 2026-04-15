<?php

namespace App\Support;

use App\Models\Locale;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Support\Facades\Cache;

/**
 * Cache keys for JSON export. Invalidation clears the "all locales" payload and each per-locale slice.
 * Works with any {@see Store} driver (Redis/Memcached/file for dev).
 */
final class TranslationExportCache
{
    private const PREFIX = 'translations.export.v1.';

    public static function key(?string $localeCode): string
    {
        return self::PREFIX.($localeCode ?? 'all');
    }

    public static function forgetAll(): void
    {
        Cache::forget(self::key(null));
        foreach (Locale::query()->pluck('code') as $code) {
            Cache::forget(self::key($code));
        }
    }
}
