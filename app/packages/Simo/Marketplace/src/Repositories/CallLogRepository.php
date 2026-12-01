<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\CallLog;
use Webkul\Core\Eloquent\Repository;

class CallLogRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return CallLog::class;
    }
}
