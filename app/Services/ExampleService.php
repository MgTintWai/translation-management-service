<?php

namespace App\Services;

use App\Contracts\ExampleRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ExampleService
{
    public function __construct(
        protected ExampleRepositoryInterface $examples
    ) {}

    public function list(): Collection
    {
        return $this->examples->all();
    }

    public function find(int $id): ?Model
    {
        return $this->examples->findById($id);
    }

    public function create(array $data): Model
    {
        return DB::transaction(fn () => $this->examples->create($data));
    }

    public function update(int $id, array $data): Model
    {
        return DB::transaction(fn () => $this->examples->update($id, $data));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->examples->delete($id));
    }

    public function searchByName(string $name): Collection
    {
        return $this->examples->findByName($name);
    }
}