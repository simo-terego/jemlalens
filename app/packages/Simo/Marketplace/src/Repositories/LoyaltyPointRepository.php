<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\LoyaltyPoint;
use Webkul\Core\Eloquent\Repository;

class LoyaltyPointRepository extends Repository
{
    /**
     * Specify the model class name.
     */
    public function model(): string
    {
        return LoyaltyPoint::class;
    }
}
