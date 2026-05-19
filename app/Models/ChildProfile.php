<?php

namespace App\Models;

use Database\Factories\ChildProfileFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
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
        'password',
        'messenger_enabled',
        'avatar_type',
        'avatar_icon',
        'social_discovery_enabled',
        'social_bio',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'messenger_enabled' => 'boolean',
            'social_discovery_enabled' => 'boolean',
        ];
    }

    /**
     * Get the conversations that the child profile is part of.
     */
    public function conversations(): BelongsToMany
    {
        return $this->belongsToMany(Conversation::class, 'conversation_participants')
            ->using(ConversationParticipant::class);
    }

    /**
     * Get the messages sent by the child profile.
     */
    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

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

    /**
     * Get the applications activated for the child profile.
     */
    public function applications(): BelongsToMany
    {
        return $this->belongsToMany(Application::class, 'child_application')
            ->using(ChildApplication::class)
            ->withPivot('settings', 'is_enabled')
            ->withTimestamps();
    }
}
