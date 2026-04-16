# Translation Management Service

API-driven Laravel service for managing localized strings across multiple locales, with tagging, search, JSON export for frontends (e.g. Vue), and token-based authentication for write operations.

**Stack:** PHP 8.2+, Laravel 12, Sanctum (API tokens), **Redis** (application cache), MySQL/SQLite (tests use in-memory SQLite and an in-memory cache store).

**Prerequisites:** PHP 8.2+, [Composer](https://getcomposer.org/), MySQL (or SQLite for a minimal DB), and a running **Redis** server matching `.env` (default `127.0.0.1:6379`). Tests do not require Redis or MySQL (see [Tests](#tests)).

Alternatively, run the **full stack** (Nginx, PHP-FPM, MySQL, Redis) with **Docker Compose** — see [Docker (development)](#docker-development).

---

## Quick start

```bash
cd translation-service
composer install
cp .env.example .env
php artisan key:generate
```

Configure your database and Redis-related variables in `.env` (see [Database](#database) and [Redis](#redis-application-cache)). **Start Redis** on the host/port in `REDIS_*` (default `127.0.0.1:6379`). Example on macOS with Homebrew: `brew services start redis` or run `redis-server` in a terminal.

If you change `.env` after the app has already booted, run `php artisan config:clear` (or restart `php artisan serve`).

Then:

```bash
php artisan migrate
php artisan db:seed
php artisan serve
```

The API is available at `http://localhost:8000/api` (when using `php artisan serve`).

**Large dataset for scalability / export testing** (see [Load testing (100k+ rows)](#load-testing-100k-rows) for details):

```bash
php artisan translations:seed-load-test
php artisan translations:seed-load-test --count=100000 --chunk=2000 --key-batch=500
```

### Seeded data

| What | Details |
|------|---------|
| **Locales** | `en`, `fr`, `es` (via `LocaleSeeder`) |
| **API user** | Email `test@example.com`, password `password` (Laravel factory default) |

Use these credentials with `POST /api/auth/login` to obtain a Bearer token for authenticated requests.

---

## Docker (development)

Docker runs the same services the app expects in production-like local setups: **Nginx** (HTTP) → **PHP-FPM** (Laravel) → **MySQL 8** and **Redis**, with a **named bridge network** and **healthchecks** so PHP starts only after the database and Redis accept connections.

| Component | Rationale |
|-----------|-----------|
| **Nginx + PHP-FPM** | Web server and PHP are separate processes; static files and FastCGI match common PHP deployments. |
| **Pinned image tags** | Reproducible builds (`mysql:8.0.36`, `nginx:1.27-alpine`, `redis:7.2-alpine`, `php:8.2-fpm-bookworm`). |
| **Healthchecks + `depends_on`** | Reduces races where `artisan migrate` runs before MySQL is ready. |
| **Single `.env.example`** | Two blocks (Local vs Docker) for DB and Redis — toggle by commenting one block and uncommenting the other (see file header). |
| **`.dockerignore`** | Smaller build context (no `vendor`, `.git`, caches). |
| **Entrypoint** | Ensures `storage/` and `bootstrap/cache/` are writable for **PHP-FPM (`www-data`)** when the project is bind-mounted from the host. |
| **Makefile** | Shortcuts for common commands (`make docker-up`, `make docker-install`, …). |

**Requirements:** [Docker](https://docs.docker.com/get-docker/) with the Compose plugin (`docker compose`).

```bash
cd translation-service
cp .env.example .env
```

Edit `.env`: **comment the LOCAL DB/Redis blocks** and **uncomment the DOCKER blocks** (see instructions at the top of `.env.example`). Then:

```bash
docker compose build
docker compose up -d
```

Install dependencies, generate the app key, migrate, and seed (first run):

```bash
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```

**Large dataset for scalability / export testing** (same command as locally; see [Load testing (100k+ rows)](#load-testing-100k-rows)):

```bash
docker compose exec app php artisan translations:seed-load-test
docker compose exec app php artisan translations:seed-load-test --count=100000 --chunk=2000 --key-batch=500
```

The API is at **`http://localhost:8000/api`** (Nginx serves `public/`; PHP talks to MySQL on port **3306** inside the network).

**Useful commands:**

| Task | Command |
|------|---------|
| Start stack | `docker compose up -d` or `make docker-up` |
| Stop stack | `docker compose down` or `make docker-down` |
| Composer install | `make docker-install` |
| Run tests | `make docker-test` or `docker compose exec app php artisan test` |
| Shell in app | `make docker-shell` |
| Logs | `make docker-logs` |

**Ports (host):**

| Port | Service |
|------|---------|
| **8000** | HTTP (Nginx → Laravel) |
| **3307** | MySQL (mapped from container `3306`; use for TablePlus, CLI, etc.) |
| **6379** | Redis |

**Note:** For Docker you can set **`QUEUE_CONNECTION=sync`** in `.env` if you do not run a queue worker (avoids needing a `jobs` table). The `.env.example` default uses `database` for local queue usage.

---

## Database

`.env.example` assumes MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=translation_service
DB_USERNAME=root
DB_PASSWORD=
```

Create the database first, then run `php artisan migrate` (and optionally `db:seed`).

For a quick local trial you can switch to SQLite:

```env
DB_CONNECTION=sqlite
# DB_DATABASE=/absolute/path/to/database.sqlite
```

Create the file with `touch database/database.sqlite` if it does not exist.

---

## Authentication

| Method | Endpoint | Notes |
|--------|----------|--------|
| Login | `POST /api/auth/login` | Body: `email`, `password`. Returns `token` (plain text, use as Bearer). |
| Logout | `POST /api/auth/logout` | Header: `Authorization: Bearer {token}`. Revokes current token. |

All **mutating** routes (create/update/delete for locales, tags, translation keys, translation values, and tag sync) require `Authorization: Bearer {token}`.

**Read-only** endpoints (list/show translations, search, export, health) are public so a frontend can consume strings without embedding credentials (adjust for production as needed).

### OpenAPI (Swagger UI)

Interactive docs are served at **`/api/documentation`** (e.g. `http://localhost:8000/api/documentation` when using `php artisan serve`). Annotations live in `app/OpenApi/` and on API controllers; regenerate the spec after changing them:

```bash
php artisan l5-swagger:generate
```

Use **Authorize** in Swagger UI and paste your personal access token from `POST /api/auth/login` (often the raw token, or `Bearer` plus the token, depending on the UI). Operations that require Sanctum are marked with the `sanctum` security scheme.

On **localhost**, the bundled Swagger UI may load assets from a CDN; if the page looks unstyled or scripts fail, check the browser console or try another network. Optional `.env` knobs: `L5_SWAGGER_GENERATE_ALWAYS=true` (regenerate on each request in dev), `L5_SWAGGER_CONST_HOST` (override the documented server URL; defaults follow `APP_URL` in config).

---

## API overview

Base path: `/api`

| Area | Public GET | Auth required |
|------|----------------|---------------|
| Health | `GET /health` | — |
| Locales | `GET /locales`, `GET /locales/{id}` | `POST/PUT/PATCH/DELETE` |
| Tags | `GET /tags`, `GET /tags/{id}` | `POST/PUT/PATCH/DELETE` |
| Translation keys | `GET /translation-keys` (paginated: `per_page`, `page`), `GET /translation-keys/{id}` | `POST/PUT/PATCH/DELETE` |
| Tag sync on a key | — | `PUT /translation-keys/{id}/tags` (`tag_ids`) |
| Translation values | `GET /translations`, `GET /translations/{id}` | `POST/PUT/PATCH/DELETE` |
| JSON export | `GET /translations/export` | Optional query: `locale` (code) |

### Search (list translations)

`GET /translations` supports query parameters:

- `locale` — locale code (e.g. `en`)
- `locale_id` — numeric locale id
- `tag` — tag name
- `tag_id` — tag id
- `key` — partial match on translation **key** (dot notation path)
- `content` — partial match on translated **value**
- `per_page`, `page` — pagination (bounds from config, see below)

---

## JSON export

`GET /translations/export` returns nested JSON: locale code → flat key path → string value, suitable for client apps.

Responses are **cached** for performance. The cache is **invalidated** when locales, translation keys, or translation values change **through the API** (`TranslationExportCache::forgetAll()`), so clients normally see up-to-date data after writes. TTL is configurable (see environment variables).

### Why the first request can be much slower than the next

Two requests in Postman can show **~1s** then **~100ms** with the **same response size** because:

1. **First request (cache miss):** Laravel runs the full SQL (joins over all translation rows you have), builds a large PHP array, **writes it to the cache store**, then JSON-encodes the HTTP body. That database and CPU work dominates latency.
2. **Second request (cache hit, until TTL expires):** The heavy query and array build are skipped. The payload is read from the **configured cache store** (Redis when `CACHE_STORE=redis`, the default in `.env.example`) and returned. You still pay for JSON encoding and transferring a large body on localhost, but the extra work is gone—hence a much lower time.

So the speedup is expected **application-level caching**, not Postman “warming up” by itself.

### Direct SQL / Workbench changes

If you change `translations`, `locales`, or `translation_keys` **only in the database**, the app **does not** run cache invalidation. The **“all locales”** export (`/translations/export`) and **per-locale** exports (`?locale=xx`) use **different cache keys**, so you can see one endpoint fresh and another stale until the TTL passes.

After DB-only edits, run:

```bash
php artisan cache:clear
```

…or perform any create/update/delete through the API once to trigger `forgetAll()`.

### Redis vs CDN (why both exist)

| Layer | What it is | In this project |
|--------|------------|-----------------|
| **Redis** (`CACHE_STORE`, `TRANSLATION_EXPORT_CACHE_TTL`) | **Origin cache** next to Laravel: avoids repeat SQL/work when building export JSON on **your** server. | Used by default for `/translations/export`. |
| **CDN** (Cloudflare, CloudFront, Fastly, …) | **Edge cache** on public hostnames: same URL can be answered near the user without hitting origin. | **Not** attached to `localhost`. Optional in production. |

They are complementary: Redis speeds **your** API; a CDN speeds **delivery** to many clients worldwide once a response can be cached at the edge.

### CDN-ready HTTP headers (optional)

When **`TRANSLATION_EXPORT_HTTP_MAX_AGE`** is greater than `0`, successful `GET /translations/export` responses include:

`Cache-Control: public, max-age=…, s-maxage=…`

— so a reverse proxy or CDN **may** cache that response (`s-maxage` applies to **shared** caches such as CDNs). **Default is `0`**: no extra header is sent, so local behaviour stays unchanged.

**Local development:** CDNs do not sit in front of `http://localhost:8000`; test headers with `curl -I` if you set a non-zero max-age. **Production:** point a hostname at your origin (or static files) and place a CDN in front; keep `s-maxage` short or **purge** edge cache on publish — Redis invalidation here does **not** purge a third-party CDN automatically.

---

## Configuration (`config/translation.php`)

| Env variable | Purpose | Default |
|--------------|---------|---------|
| `TRANSLATION_EXPORT_CACHE_TTL` | Export JSON cache lifetime (seconds) | `3600` |
| `TRANSLATION_EXPORT_HTTP_MAX_AGE` | If &gt; `0`, sets `Cache-Control` `max-age` on export for browsers/CDN edge (seconds). `0` = omit header | `0` |
| `TRANSLATION_EXPORT_HTTP_S_MAXAGE` | Shared max-age for CDNs; `0` = use same value as `TRANSLATION_EXPORT_HTTP_MAX_AGE` | `0` |
| `TRANSLATION_DEFAULT_PER_PAGE` | Default page size for `GET /translations` | `50` |
| `TRANSLATION_MAX_PER_PAGE` | Maximum `per_page` allowed | `100` |

### Redis (application cache)

Laravel’s **`Cache`** facade (used by JSON export, etc.) reads **`CACHE_STORE`** from `config/cache.php`. This project uses **`redis`** by default in `.env.example`.

| Variable | Role |
|----------|------|
| `CACHE_STORE` | Set to `redis` (default in `.env.example`). |
| `REDIS_CLIENT` | `predis` uses the **Predis** library (declared in `composer.json`). Alternatively set `phpredis` if the **phpredis** PHP extension is installed. |
| `REDIS_HOST`, `REDIS_PORT`, `REDIS_PASSWORD` | Point at your Redis server. |
| `REDIS_CACHE_DB` | Logical Redis database index for the **cache** connection (see `config/database.php` → `redis.cache`). Defaults to `1` so sessions/queues can use DB `0` if needed. |

**Tests:** `phpunit.xml` sets `CACHE_STORE=array`, so PHPUnit does **not** require a running Redis instance.

**Application code:** no changes are required; `TranslationExportService` and `TranslationExportCache` already use `Cache::`.

---

## Load testing (100k+ rows)

Bulk-inserts translation keys and rows for scalability testing. The same commands appear under [Quick start](#quick-start) and [Docker](#docker-development) so you can run them after setup. Keys are prefixed with `__loadtest.{timestamp}.*` so you can identify or delete them later.

```bash
# Default: ~100,000 translation rows (see command help for options)
php artisan translations:seed-load-test
```

Examples:

```bash
php artisan translations:seed-load-test --count=150000 --chunk=2000 --key-batch=500
```

- If **no active locales** exist, the command creates **en**, **fr**, and **es** automatically. With `db:seed`, `LocaleSeeder` already provides those locales.

---

## Tests

```bash
php artisan test
```

PHPUnit uses **SQLite in-memory** (see `phpunit.xml`). No MySQL required for tests.

Code style (PSR-12 style via Laravel Pint):

```bash
./vendor/bin/pint
```

### Postman

Import `note/Translation-Service.postman_collection.json` into Postman. It sets `baseUrl` to `http://localhost:8000/api`, runs **Login** to store the Bearer token, and uses scripts to capture `locale_id`, tag ids, and translation ids from responses.

---

## Design

### Data model

- **Locales** — Languages (code, name, active flag). Extensible by adding rows.
- **Tags** — Labels such as `mobile`, `desktop`, `web`.
- **Translation keys** — Stable identifiers (dot paths, e.g. `app.greeting`). Tags attach to **keys** (many-to-many via `translation_tag`), so all locales for that key share the same tags.
- **Translations** — One row per (key, locale) with the string `value`. Unique constraint on `(translation_key_id, locale_id)`.

Indexes support common filters and export/search paths (including composite indexes where useful).

### Application layers

- **HTTP:** Form requests for validation (store/update share `LocaleRequest`, `TagRequest`, `TranslationKeyRequest`, `TranslationValueRequest`; list/index uses separate `Index*` requests), API resources for JSON shape, controllers kept thin.
- **Domain:** Services orchestrate use cases; **repositories** encapsulate persistence; **DTOs** carry data between layers.
- **Queries:** Dedicated query object for translation search (joins/subqueries instead of deep `whereHas` trees where appropriate).
- **Auth:** Laravel Sanctum personal access tokens for API users.

### Export performance

Export builds the nested structure with **set-based queries** and **Laravel cache**; cache keys are cleared on relevant writes so exports stay consistent with API mutations.

On **MySQL / MariaDB**, the cold path runs **`JSON_OBJECTAGG` once per active locale** (`WHERE translations.locale_id = ?`), so MySQL never does a huge **`GROUP BY` over the full join** (which can exhaust **sort buffer** memory on large tables). **SQLite** (e.g. tests) keeps a row-by-row loop.

---

## Performance expectations

The assessment targets **sub‑200ms** typical API latency and **sub‑500ms** export under large datasets. Actual numbers depend on hardware, database tuning, dataset size, and whether the export response is **cached**. After seeding, measure with `curl -w` or Postman; repeat requests after the first hit are usually dominated by cache + transfer time.

---

## Thank you

Thank you for reviewing this project. I appreciate your time and any feedback.

---

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
