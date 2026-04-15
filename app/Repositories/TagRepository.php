<?php

namespace App\Repositories;

use App\Contracts\TagRepositoryInterface;
use App\Models\Tag;

class TagRepository extends BaseRepository implements TagRepositoryInterface
{
    public function __construct(Tag $tag)
    {
        parent::__construct($tag);
    }

    public function findByName(string $name): ?Tag
    {
        return $this->execute(
            fn () => $this->model->newQuery()->where('name', $name)->first(),
            'find tag by name'
        );
    }
}
