<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\ReviewReply;
use Webkul\Core\Eloquent\Repository;

class ReviewReplyRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return ReviewReply::class;
    }
}
