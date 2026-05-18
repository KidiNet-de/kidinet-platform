<?php

namespace App\Models;

use Database\Factories\FamilyFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Family extends Model
{
    /** @use HasFactory<FamilyFactory> */
    use HasFactory, HasUuids;

    protected $fillable = ['name'];

    /**
     * Get the guardians (users) for the family.
     */
    public function guardians(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the child profiles for the family.
     */
    public function childProfiles(): HasMany
    {
        return $this->hasMany(ChildProfile::class);
    }

    /**
     * Get the domain whitelists for the family.
     */
    public function domainWhitelists(): HasMany
    {
        return $this->hasMany(DomainWhitelist::class);
    }
}
