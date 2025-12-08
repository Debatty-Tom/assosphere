<?php

namespace App\Models;

use Hiker\Tracks\Concerns\HasResource;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory, HasResource;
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
}
