<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\PosSale;
use Webkul\Core\Eloquent\Repository;

class PosSaleRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return PosSale::class;
    }
}
