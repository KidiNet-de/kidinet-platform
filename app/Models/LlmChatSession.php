<?php

namespace App\Models;

use Database\Factories\LlmChatSessionFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LlmChatSession extends Model
{
    /** @use HasFactory<LlmChatSessionFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'child_profile_id',
    ];

    /**
     * Get the child profile that the chat session belongs to.
     */
    public function childProfile(): BelongsTo
    {
        return $this->belongsTo(ChildProfile::class);
    }

    /**
     * Get the messages for the chat session.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(LlmChatMessage::class, 'session_id');
    }
}
