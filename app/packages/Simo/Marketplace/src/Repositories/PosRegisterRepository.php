<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\PosRegister;
use Webkul\Core\Eloquent\Repository;

class PosRegisterRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return PosRegister::class;
    }
}
