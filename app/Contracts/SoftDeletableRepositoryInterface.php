<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Extends core CRUD with soft-delete restore and permanent removal.
 * Implementations should use models that use {check SoftDeletes}.
 */
interface SoftDeletableRepositoryInterface extends BaseInterface
{
    public function restore(int $id): Model;

    public function forceDelete(int $id): bool;
}
