<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\TrackingEvent;
use Webkul\Core\Eloquent\Repository;

class TrackingEventRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return TrackingEvent::class;
    }
}
