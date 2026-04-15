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
    | Paginated translation index
    |--------------------------------------------------------------------------
    */
    'pagination' => [
        'default_per_page' => (int) env('TRANSLATION_DEFAULT_PER_PAGE', 50),
        'max_per_page' => (int) env('TRANSLATION_MAX_PER_PAGE', 100),
    ],
];
