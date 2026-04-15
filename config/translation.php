<?php

return [
    /*
    |--------------------------------------------------------------------------
    | JSON export cache (seconds)
    |--------------------------------------------------------------------------
    */
    'export_cache_ttl' => (int) env('TRANSLATION_EXPORT_CACHE_TTL', 3600),

    /*
    |--------------------------------------------------------------------------
    | HTTP cache for export JSON (CDN / browser)
    |--------------------------------------------------------------------------
    |
    | When export_http_max_age > 0, GET /translations/export responses include
    | Cache-Control: public, max-age=..., s-maxage=... so a CDN can cache.
    | Default 0 = no extra headers (unchanged local behaviour; see README CDN).
    |
    */
    'export_http_max_age' => max(0, (int) env('TRANSLATION_EXPORT_HTTP_MAX_AGE', 0)),
    'export_http_s_maxage' => max(0, (int) env('TRANSLATION_EXPORT_HTTP_S_MAXAGE', 0)),

    /*
    |--------------------------------------------------------------------------
    | Paginated translation index
    |--------------------------------------------------------------------------
    */
    'pagination' => [
        'default_per_page' => (int) env('TRANSLATION_DEFAULT_PER_PAGE', 50),
        'max_per_page' => (int) env('TRANSLATION_MAX_PER_PAGE', 100),
    ],
];
