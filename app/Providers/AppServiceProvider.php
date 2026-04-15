<?php

namespace App\Providers;

use App\Contracts\LocaleRepositoryInterface;
use App\Contracts\TagRepositoryInterface;
use App\Contracts\TranslationKeyRepositoryInterface;
use App\Contracts\TranslationRepositoryInterface;
use App\Repositories\LocaleRepository;
use App\Repositories\TagRepository;
use App\Repositories\TranslationKeyRepository;
use App\Repositories\TranslationRepository;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind domain repository interfaces here when implemented,
        $this->app->bind(LocaleRepositoryInterface::class, LocaleRepository::class);
        $this->app->bind(TagRepositoryInterface::class, TagRepository::class);
        $this->app->bind(TranslationKeyRepositoryInterface::class, TranslationKeyRepository::class);
        $this->app->bind(TranslationRepositoryInterface::class, TranslationRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (env('APP_ENV') !== 'local') {
            URL::forceScheme('https');
        }
    }
}
