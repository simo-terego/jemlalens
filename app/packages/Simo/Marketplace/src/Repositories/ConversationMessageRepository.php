<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\ConversationMessage;
use Webkul\Core\Eloquent\Repository;

class ConversationMessageRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return ConversationMessage::class;
    }
}
