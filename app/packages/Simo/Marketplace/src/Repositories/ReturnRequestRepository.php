<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\ReturnRequest;
use Webkul\Core\Eloquent\Repository;

class ReturnRequestRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return ReturnRequest::class;
    }
}
