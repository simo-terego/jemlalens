<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\SellerReport;
use Webkul\Core\Eloquent\Repository;

class SellerReportRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return SellerReport::class;
    }
}
