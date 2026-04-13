<?php

namespace App\Repositories;

use App\Contracts\SoftDeletableRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Base repository for models using {check SoftDeletes}.
 */
abstract class SoftDeletableRepository extends BaseRepository implements SoftDeletableRepositoryInterface
{
    public function restore(int $id): Model
    {
        return $this->execute(
            function () use ($id) {
                $record = $this->model->withTrashed()->findOrFail($id);
                $record->restore();
                $record->refresh();

                return $record;
            },
            "restore record with ID {$id}"
        );
    }

    public function forceDelete(int $id): bool
    {
        return $this->execute(
            fn () => $this->model->withTrashed()->findOrFail($id)->forceDelete(),
            "force delete record with ID {$id}"
        );
    }
}
