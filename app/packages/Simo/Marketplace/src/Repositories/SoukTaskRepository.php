<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\SoukTask;
use Webkul\Core\Eloquent\Repository;

class SoukTaskRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return SoukTask::class;
    }
}
