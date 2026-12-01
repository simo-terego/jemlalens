<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    /**
     * Conversation statuses.
     */
    public const STATUS_OPEN = 'open';

    public const STATUS_CLOSED = 'closed';

    /**
     * The table associated with the model.
     */
    protected $table = 'marketplace_conversations';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'customer_phone',
        'customer_name',
        'cod_case_id',
        'order_id',
        'channel',
        'ai_paused',
        'status',
        'last_message_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'ai_paused' => 'boolean',
        'last_message_at' => 'datetime',
    ];

    /**
     * The COD case this conversation is about.
     */
    public function codCase(): BelongsTo
    {
        return $this->belongsTo(CodCase::class, 'cod_case_id');
    }

    /**
     * The messages of this conversation, oldest first.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(ConversationMessage::class)->orderBy('id');
    }

    /**
     * The latest message of this conversation.
     */
    public function latestMessage(): HasMany
    {
        return $this->hasMany(ConversationMessage::class)->orderByDesc('id')->limit(1);
    }
}
