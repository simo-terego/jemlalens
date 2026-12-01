<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\Shipment;
use Webkul\Core\Eloquent\Repository;

class ShipmentRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return Shipment::class;
    }
}
