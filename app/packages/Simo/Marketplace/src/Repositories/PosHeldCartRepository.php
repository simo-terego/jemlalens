<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\PosHeldCart;
use Webkul\Core\Eloquent\Repository;

class PosHeldCartRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return PosHeldCart::class;
    }
}
