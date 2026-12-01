<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConversationMessage extends Model
{
    /**
     * Message directions.
     */
    public const DIRECTION_IN = 'in';

    public const DIRECTION_OUT = 'out';

    /**
     * The table associated with the model.
     */
    protected $table = 'marketplace_conversation_messages';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'conversation_id',
        'direction',
        'body',
        'intent',
        'product_id',
        'sent_by',
    ];

    /**
     * The conversation this message belongs to.
     */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }
}
