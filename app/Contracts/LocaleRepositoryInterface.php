<?php

namespace App\Contracts;

use App\Models\Locale;
use Illuminate\Database\Eloquent\Collection;

interface LocaleRepositoryInterface extends BaseInterface
{
    public function findByCode(string $code): ?Locale;

    /**
     * Active locales only (for exports and public-facing lists).
     *
     * @return Collection<int, Locale>
     */
    public function allActive(): Collection;
}
