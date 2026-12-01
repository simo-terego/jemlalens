<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\Courier;
use Webkul\Core\Eloquent\Repository;

class CourierRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return Courier::class;
    }
}
