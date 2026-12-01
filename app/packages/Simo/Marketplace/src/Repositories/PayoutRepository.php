<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\Payout;
use Webkul\Core\Eloquent\Repository;

class PayoutRepository extends Repository
{
    /**
     * Specify the model class name.
     */
    public function model(): string
    {
        return Payout::class;
    }
}
