<?php

namespace App\Console\Commands;

use App\Models\Locale;
use App\Support\TranslationExportCache;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SeedTranslationsLoadTestCommand extends Command
{
    protected $signature = 'translations:seed-load-test
        {--count=100000 : Target number of translation rows (approximate)}
        {--chunk=1000 : Max rows per INSERT batch for translations}
        {--key-batch=500 : Keys per INSERT batch for translation_keys}';

    protected $description = 'Bulk-insert translation_keys and translations for scalability testing (100k+ rows). Keys are prefixed so you can delete them later (LIKE \'__loadtest.%\'). Creates default locales (en, fr, es) if none are active so the command works on a fresh database.';

    public function handle(): int
    {
        $target = max(1, (int) $this->option('count'));
        $chunk = max(100, (int) $this->option('chunk'));
        $keyBatchSize = max(50, (int) $this->option('key-batch'));

        $locales = $this->activeLocalesOrBootstrapDefaults();
        if ($locales->isEmpty()) {
            $this->error('No active locales available after bootstrap.');

            return self::FAILURE;
        }

        $localeIds = $locales->pluck('id')->all();
        $numLocales = count($localeIds);
        $keysNeeded = (int) ceil($target / $numLocales);

        $this->info("Locales: {$numLocales}. Keys to create: {$keysNeeded}. Expected translation rows: ~".($keysNeeded * $numLocales).'.');

        $prefix = '__loadtest.'.time().'.';

        $bar = $this->output->createProgressBar($keysNeeded);
        $bar->start();

        $keyBatch = [];
        for ($i = 1; $i <= $keysNeeded; $i++) {
            $now = now();
            $keyBatch[] = [
                'key' => $prefix.$i,
                'description' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($keyBatch) >= $keyBatchSize || $i === $keysNeeded) {
                $beforeMax = (int) (DB::table('translation_keys')->max('id') ?? 0);
                DB::table('translation_keys')->insert($keyBatch);
                $keyIds = DB::table('translation_keys')->where('id', '>', $beforeMax)->orderBy('id')->pluck('id');
                $this->insertTranslationsForKeys($keyIds, $localeIds, $chunk);
                $bar->advance($keyIds->count());
                $keyBatch = [];
            }
        }

        $bar->finish();
        $this->newLine();

        TranslationExportCache::forgetAll();

        $actual = (int) DB::table('translations')
            ->join('translation_keys', 'translations.translation_key_id', '=', 'translation_keys.id')
            ->where('translation_keys.key', 'like', '__loadtest.%')
            ->count();
        $this->info("Finished. Total translation rows tied to __loadtest.* keys: {$actual}");

        return self::SUCCESS;
    }

    /**
     * @return Collection<int, Locale>
     */
    private function activeLocalesOrBootstrapDefaults(): Collection
    {
        $locales = Locale::query()->where('is_active', true)->orderBy('id')->get();
        if ($locales->isNotEmpty()) {
            return $locales;
        }

        $this->info('No active locales found. Creating defaults: en, fr, es.');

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

        return Locale::query()->where('is_active', true)->orderBy('id')->get();
    }

    /**
     * @param  iterable<int, int>  $keyIds
     * @param  list<int>  $localeIds
     */
    private function insertTranslationsForKeys(iterable $keyIds, array $localeIds, int $chunk): void
    {
        $rows = [];
        $now = now();
        foreach ($keyIds as $keyId) {
            foreach ($localeIds as $localeId) {
                $rows[] = [
                    'translation_key_id' => $keyId,
                    'locale_id' => $localeId,
                    'value' => 'loadtest '.$keyId.'-'.$localeId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                if (count($rows) >= $chunk) {
                    DB::table('translations')->insert($rows);
                    $rows = [];
                }
            }
        }
        if ($rows !== []) {
            DB::table('translations')->insert($rows);
        }
    }
}
