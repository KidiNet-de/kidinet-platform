<?php

namespace App\Models;

use Database\Factories\ChildProfileFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class ChildProfile extends Model implements HasMedia
{
    /** @use HasFactory<ChildProfileFactory> */
    use HasFactory, HasUuids, InteractsWithMedia;

    protected $fillable = [
        'family_id',
        'pseudonym',
        'birth_year',
        'content_level',
    ];

    /**
     * Get the family that owns the child profile.
     */
    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }

    /**
     * Get the approved YouTube channels for the child profile.
     */
    public function approvedYoutubeChannels(): HasMany
    {
        return $this->hasMany(ApprovedYoutubeChannel::class);
    }

    /**
     * Get the activity logs for the child profile.
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    /**
     * Get the LLM chat sessions for the child profile.
     */
    public function llmChatSessions(): HasMany
    {
        return $this->hasMany(LlmChatSession::class);
    }
}
