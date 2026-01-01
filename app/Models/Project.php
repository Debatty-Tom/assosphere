<?php

namespace App\Models;

use Hiker\Tracks\Concerns\HasResource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasResource, SoftDeletes;
    protected $fillable = [
        'name',
        'description',
    ];

    public function projectEditions() : HasMany
    {
        return $this->hasMany(ProjectEdition::class)->withTrashed();
    }

    public function notes() : HasMany
    {
        return $this->hasMany(Note::class)->withTrashed();
    }

    public function assignments() : HasMany
    {
        return $this->hasMany(Assignment::class)->withTrashed();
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
}
