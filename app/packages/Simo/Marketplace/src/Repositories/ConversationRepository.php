<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\Conversation;
use Webkul\Core\Eloquent\Repository;

class ConversationRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return Conversation::class;
    }
}
