<?php

namespace App\Repositories;

use App\Contracts\LocaleRepositoryInterface;
use App\Models\Locale;
use Illuminate\Database\Eloquent\Collection;

class LocaleRepository extends BaseRepository implements LocaleRepositoryInterface
{
    public function __construct(Locale $locale)
    {
        parent::__construct($locale);
    }

    public function findByCode(string $code): ?Locale
    {
        return $this->execute(
            fn () => $this->model->newQuery()->where('code', $code)->first(),
            'find locale by code'
        );
    }

    public function allActive(): Collection
    {
        return $this->execute(
            fn () => $this->model->newQuery()->where('is_active', true)->orderBy('code')->get(),
            'fetch active locales'
        );
    }
}
