<?php

namespace Database\Seeders;

use App\Support\DefaultLocales;
use Illuminate\Database\Seeder;

/**
 * Baseline locales for local dev and demos. Idempotent (safe to re-run).
 * Definitions live in {@see DefaultLocales} (shared with load-test command).
 */
class LocaleSeeder extends Seeder
{
    public function run(): void
    {
        DefaultLocales::sync();
    }
}
