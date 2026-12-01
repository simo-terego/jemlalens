<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\HomepageSection;
use Webkul\Core\Eloquent\Repository;

class HomepageSectionRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return HomepageSection::class;
    }
}
