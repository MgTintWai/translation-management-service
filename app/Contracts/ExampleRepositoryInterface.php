<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;

/**
 * Illustrates how a domain module extends the shared {check BaseInterface}.
 * Replace Example* with your real aggregate (e.g. Translation) when you build the assessment.
 */
interface ExampleRepositoryInterface extends BaseInterface
{
    public function findByName(string $name): Collection;
}