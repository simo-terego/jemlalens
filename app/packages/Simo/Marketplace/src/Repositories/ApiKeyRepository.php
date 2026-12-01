<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\ApiKey;
use Webkul\Core\Eloquent\Repository;

class ApiKeyRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return ApiKey::class;
    }
}
