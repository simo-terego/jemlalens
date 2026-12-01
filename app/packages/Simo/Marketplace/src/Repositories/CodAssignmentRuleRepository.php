<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\CodAssignmentRule;
use Webkul\Core\Eloquent\Repository;

class CodAssignmentRuleRepository extends Repository
{
    /**
     * Specify the model class name.
     */
    public function model(): string
    {
        return CodAssignmentRule::class;
    }

    /**
     * Active rules in distribution order.
     */
    public function activeOrdered()
    {
        return $this->findWhere(['is_active' => true])
            ->sortBy(['sort_order', 'id']);
    }
}
