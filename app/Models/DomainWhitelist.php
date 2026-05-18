<?php

namespace App\Models;

use Database\Factories\DomainWhitelistFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DomainWhitelist extends Model
{
    /** @use HasFactory<DomainWhitelistFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'family_id',
        'domain',
    ];

    /**
     * Get the family that the domain whitelist belongs to.
     */
    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }
}
