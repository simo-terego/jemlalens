<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\SoukPayment;
use Webkul\Core\Eloquent\Repository;

class SoukPaymentRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return SoukPayment::class;
    }
}
