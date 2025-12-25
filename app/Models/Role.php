<?php

namespace App\Models;

use Hiker\Tracks\Concerns\HasResource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasResource;
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function userOrganizations(): HasMany
    {
        return $this->hasMany(OrganizationUser::class);
    }
}
