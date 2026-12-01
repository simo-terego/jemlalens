<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\CashMovement;
use Webkul\Core\Eloquent\Repository;

class CashMovementRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return CashMovement::class;
    }
}
