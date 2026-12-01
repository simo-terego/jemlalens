<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\SellerFollow;
use Webkul\Core\Eloquent\Repository;

class SellerFollowRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return SellerFollow::class;
    }
}
