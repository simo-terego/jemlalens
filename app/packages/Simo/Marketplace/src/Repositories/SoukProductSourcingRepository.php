<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\SoukProductSourcing;
use Webkul\Core\Eloquent\Repository;

class SoukProductSourcingRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return SoukProductSourcing::class;
    }
}
