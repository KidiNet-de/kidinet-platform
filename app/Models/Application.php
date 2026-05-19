<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Application extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'slug',
        'name',
        'icon',
        'description',
        'is_active',
    ];

    /**
     * Get the child profiles that have this application activated.
     */
    public function childProfiles(): BelongsToMany
    {
        return $this->belongsToMany(ChildProfile::class, 'child_application')
            ->using(ChildApplication::class)
            ->withPivot('settings', 'is_enabled')
            ->withTimestamps();
    }

    /**
     * Get the configuration for this application.
     */
    public function getConfig(): array
    {
        return config("kidinet.apps.{$this->slug}", []);
    }
}
