<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\CodCase;
use Webkul\Core\Eloquent\Repository;

class CodCaseRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return CodCase::class;
    }
}
