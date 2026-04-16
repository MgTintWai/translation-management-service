<?php

namespace App\OpenApi;

/**
 * Swagger UI tag names — use in #[OA\Get] / #[OA\Post] / … `tags:` so names stay consistent.
 */
final class OpenApiTags
{
    public const HEALTH = 'Health';

    public const AUTHENTICATION = 'Authentication';

    public const LOCALES = 'Locales';

    public const TAGS = 'Tags';

    public const TRANSLATION_KEYS = 'Translation keys';

    public const TRANSLATIONS = 'Translations';

    public const EXPORT = 'Export';
}