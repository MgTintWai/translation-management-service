<?php

namespace App\Contracts;

use App\Models\Tag;

interface TagRepositoryInterface extends BaseInterface
{
    public function findByName(string $name): ?Tag;
}
