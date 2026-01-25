<?php

namespace App\Models;

use App\BelongsToOrganization;
use Hiker\Tracks\Concerns\HasResource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model implements BelongsToOrganization
{
    use HasResource, SoftDeletes;
    protected $fillable = [
        'title',
        'description',
        'date',
        'status',
        'organization_id',
    ];
    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, Assignment::class)
            ->withPivot('assigned_by')
            ->withTimestamps();
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function getOrganizationId(): int
    {
        return $this->organization_id;
    }
}
