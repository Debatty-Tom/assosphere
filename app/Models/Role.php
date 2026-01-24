<?php

namespace App\Models;

use App\BelongsToOrganization;
use Hiker\Tracks\Concerns\HasResource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model implements BelongsToOrganization
{
    use HasResource;

    protected $fillable = [
        'reference',
        'name',
        'organization_id',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function organizationUsers(): HasMany
    {
        return $this->hasMany(OrganizationUser::class);
    }

    public function getOrganizationId(): int
    {
        return $this->organization_id;
    }
}
