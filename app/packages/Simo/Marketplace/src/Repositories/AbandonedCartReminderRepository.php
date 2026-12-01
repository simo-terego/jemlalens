<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\AbandonedCartReminder;
use Webkul\Core\Eloquent\Repository;

class AbandonedCartReminderRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return AbandonedCartReminder::class;
    }
}
