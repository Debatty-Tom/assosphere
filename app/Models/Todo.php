<?php

namespace App\Models;

use Hiker\Components\Fields\HasMany\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Todo extends Model
{
    protected $fillable = [
        'title',
        'description',
        'date',
        'status',
    ];
    public function assignment(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, Assignment::class)
            ->withPivot('assigned_by')
            ->withTimestamps();
    }
}
