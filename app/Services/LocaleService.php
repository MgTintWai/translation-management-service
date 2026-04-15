<?php

namespace App\Services;

use App\Contracts\LocaleRepositoryInterface;
use App\DTOs\LocaleDto;
use App\Models\Locale;
use App\Support\TranslationExportCache;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Application layer for locales. Controllers stay thin; validation lives in Form Requests (later).
 */
final class LocaleService
{
    public function __construct(
        private readonly LocaleRepositoryInterface $locales,
    ) {}

    public function create(LocaleDto $dto): Locale
    {
        $locale = DB::transaction(fn () => $this->locales->create($dto->toArray()));
        TranslationExportCache::forgetAll();

        return $locale;
    }

    public function update(int $id, LocaleDto $dto): Locale
    {
        $locale = DB::transaction(fn () => $this->locales->update($id, $dto->toArray()));
        TranslationExportCache::forgetAll();

        return $locale;
    }

    public function delete(int $id): bool
    {
        $deleted = DB::transaction(fn () => $this->locales->delete($id));
        TranslationExportCache::forgetAll();

        return $deleted;
    }

    public function find(int $id): ?Locale
    {
        $row = $this->locales->findById($id);

        return $row instanceof Locale ? $row : null;
    }

    public function findByCode(string $code): ?Locale
    {
        return $this->locales->findByCode($code);
    }

    /**
     * @return Collection<int, Locale>
     */
    public function list(): Collection
    {
        return $this->locales->all();
    }

    /**
     * @return Collection<int, Locale>
     */
    public function listActive(): Collection
    {
        return $this->locales->allActive();
    }
}
