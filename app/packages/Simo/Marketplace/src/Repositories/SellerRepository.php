<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\Seller;
use Webkul\Core\Eloquent\Repository;

class SellerRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return Seller::class;
    }
}
