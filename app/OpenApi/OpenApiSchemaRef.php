<?php

namespace App\OpenApi;

/**
 * OpenAPI 3 component schema $ref targets — must match `schema:` on #[OA\Schema] classes.
 */
final class OpenApiSchemaRef
{
    public const AUTH_USER = '#/components/schemas/AuthUser';

    public const AUTH_LOGIN_SUCCESS = '#/components/schemas/AuthLoginSuccess';

    public const HTTP_VALIDATION_ERROR = '#/components/schemas/HttpValidationError';

    public const LOCALE_ATTRIBUTES = '#/components/schemas/LocaleAttributes';

    public const LOCALE_RESOURCE = '#/components/schemas/LocaleResource';

    public const LOCALE_COLLECTION = '#/components/schemas/LocaleCollection';

    public const TAG_ATTRIBUTES = '#/components/schemas/TagAttributes';

    public const TAG_RESOURCE = '#/components/schemas/TagResource';

    public const TAG_COLLECTION = '#/components/schemas/TagCollection';

    public const TRANSLATION_KEY_TAG = '#/components/schemas/TranslationKeyTag';

    public const TRANSLATION_KEY_ATTRIBUTES = '#/components/schemas/TranslationKeyAttributes';

    public const TRANSLATION_KEY_RESOURCE = '#/components/schemas/TranslationKeyResource';

    public const TRANSLATION_KEYS_PAGINATED = '#/components/schemas/TranslationKeysPaginated';

    public const TRANSLATION_VALUE_RESOURCE = '#/components/schemas/TranslationValueResource';

    public const TRANSLATIONS_PAGINATED = '#/components/schemas/TranslationsPaginated';

    public const TRANSLATION_EXPORT_PAYLOAD = '#/components/schemas/TranslationExportPayload';
}