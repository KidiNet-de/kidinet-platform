<?php

namespace App\Models;

use Database\Factories\LlmChatMessageFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LlmChatMessage extends Model
{
    /** @use HasFactory<LlmChatMessageFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'session_id',
        'sender_type',
        'content',
        'flagged_by_mod',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'flagged_by_mod' => 'boolean',
        ];
    }

    /**
     * Get the session that the message belongs to.
     */
    public function session(): BelongsTo
    {
        return $this->belongsTo(LlmChatSession::class, 'session_id');
    }
}
