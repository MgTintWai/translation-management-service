<?php

namespace App\Services;

use App\Contracts\TagRepositoryInterface;
use App\DTOs\TagDto;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

final class TagService
{
    public function __construct(
        private readonly TagRepositoryInterface $tags,
    ) {}

    public function create(TagDto $dto): Tag
    {
        return DB::transaction(fn () => $this->tags->create($dto->toArray()));
    }

    public function update(int $id, TagDto $dto): Tag
    {
        return DB::transaction(fn () => $this->tags->update($id, $dto->toArray()));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->tags->delete($id));
    }

    public function find(int $id): ?Tag
    {
        $row = $this->tags->findById($id);

        return $row instanceof Tag ? $row : null;
    }

    public function findByName(string $name): ?Tag
    {
        return $this->tags->findByName($name);
    }

    /**
     * @return Collection<int, Tag>
     */
    public function list(): Collection
    {
        return $this->tags->all();
    }
}
