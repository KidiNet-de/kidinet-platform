<?php

namespace App\Models;

use Database\Factories\ApprovedYoutubeChannelFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApprovedYoutubeChannel extends Model
{
    /** @use HasFactory<ApprovedYoutubeChannelFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'child_profile_id',
        'channel_id',
        'channel_name',
    ];

    /**
     * Get the child profile that the YouTube channel is approved for.
     */
    public function childProfile(): BelongsTo
    {
        return $this->belongsTo(ChildProfile::class);
    }
}
