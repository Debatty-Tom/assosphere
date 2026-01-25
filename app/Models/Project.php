<?php

namespace App\Models;

use App\BelongsToOrganization;
use Hiker\Tracks\Concerns\HasResource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model implements BelongsToOrganization
{
    use HasResource, SoftDeletes;
    protected $fillable = [
        'name',
        'description',
    ];

    public function projectEditions() : HasMany
    {
        return $this->hasMany(ProjectEdition::class);
    }

    public function notes() : HasMany
    {
        return $this->hasMany(Note::class);
    }

    public function assignments() : HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function tasks(): BelongsToMany
    {
        return $this->belongsToMany(
            Task::class,
            'assignments'
        )->withTrashed();
    }

    public function getOrganizationId(): int
    {
        return $this->organization_id;
    }
}
