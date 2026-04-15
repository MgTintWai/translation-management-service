<?php

namespace App\Services;

use App\Support\TranslationExportCache;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use JsonException;

/**
 * Builds nested JSON maps (locale → key → value) with optional Laravel cache.
 *
 * On MySQL/MariaDB, aggregation uses one {@see JSON_OBJECTAGG} query **per locale**
 * (filtering by `locale_id`) so the server never runs a huge `GROUP BY` over the full
 * join — that avoids "Out of sort memory" on large datasets while keeping aggregation in SQL.
 */
final class TranslationExportService
{
    /**
     * Cached export (invalidated when locales, keys, or translation values change).
     *
     * @return array<string, array<string, string>>
     */
    public function export(?string $localeCode = null): array
    {
        return Cache::remember(
            TranslationExportCache::key($localeCode),
            (int) config('translation.export_cache_ttl', 3600),
            fn () => $this->buildPayload($localeCode)
        );
    }

    /**
     * Bypass cache (e.g. tests or admin refresh).
     *
     * @return array<string, array<string, string>>
     */
    public function buildPayload(?string $localeCode = null): array
    {
        if ($this->supportsSqlJsonAggregation()) {
            return $this->buildPayloadWithSqlAggregation($localeCode);
        }

        return $this->buildPayloadRowByRow($localeCode);
    }

    /**
     * @return array<string, array<string, string>>
     */
    private function buildPayloadRowByRow(?string $localeCode): array
    {
        $query = DB::table('translations')
            ->join('translation_keys', 'translations.translation_key_id', '=', 'translation_keys.id')
            ->join('locales', 'translations.locale_id', '=', 'locales.id')
            ->where('locales.is_active', true)
            ->select([
                'locales.code as locale_code',
                'translation_keys.key as key',
                'translations.value as value',
            ]);

        if ($localeCode !== null && $localeCode !== '') {
            $query->where('locales.code', $localeCode);
        }

        $rows = $query
            ->orderBy('locales.code')
            ->orderBy('translation_keys.key')
            ->get();

        $out = [];
        foreach ($rows as $row) {
            $locale = $row->locale_code;
            if (! isset($out[$locale])) {
                $out[$locale] = [];
            }
            $out[$locale][$row->key] = $row->value;
        }

        return $out;
    }

    /**
     * MySQL 5.7.22+ / MariaDB 10.5.0+ — one aggregate query per locale (no giant GROUP BY).
     *
     * @return array<string, array<string, string>>
     */
    private function buildPayloadWithSqlAggregation(?string $localeCode): array
    {
        $localesQuery = DB::table('locales')
            ->where('is_active', true)
            ->orderBy('code');

        if ($localeCode !== null && $localeCode !== '') {
            $localesQuery->where('code', $localeCode);
        }

        $locales = $localesQuery->get(['id', 'code']);

        $aggregateSql = <<<'SQL'
                SELECT JSON_OBJECTAGG(translation_keys.key, translations.value) AS keys_json
                FROM translations
                INNER JOIN translation_keys ON translations.translation_key_id = translation_keys.id
                WHERE translations.locale_id = ?
            SQL;

        $out = [];
        foreach ($locales as $locale) {
            $row = DB::selectOne($aggregateSql, [$locale->id]);
            $json = $row->keys_json ?? null;

            if ($json === null) {
                $out[$locale->code] = [];

                continue;
            }

            try {
                /** @var array<string, string>|null $decoded */
                $decoded = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
            } catch (JsonException) {
                $out[$locale->code] = [];

                continue;
            }

            $out[$locale->code] = is_array($decoded) ? $decoded : [];
        }

        return $out;
    }

    private function supportsSqlJsonAggregation(): bool
    {
        return in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true);
    }
}
