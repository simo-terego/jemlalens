<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\SellerCoupon;
use Webkul\Core\Eloquent\Repository;

class SellerCouponRepository extends Repository
{
    /**
     * Specify the model class name.
     */
    public function model(): string
    {
        return SellerCoupon::class;
    }
}
