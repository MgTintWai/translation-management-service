<?php

namespace App\Repositories;

use App\Contracts\ExampleRepositoryInterface;
use App\Models\Example;
use Illuminate\Database\Eloquent\Collection;

class ExampleRepository extends BaseRepository implements ExampleRepositoryInterface
{
    public function __construct(Example $example)
    {
        parent::__construct($example);
    }

    public function findByName(string $name): Collection
    {
        return $this->execute(
            fn () => $this->model->newQuery()->where('name', 'like', '%'.$name.'%')->get(),
            'find examples by name'
        );
    }
}