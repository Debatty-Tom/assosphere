<?php

namespace App\Models;

use Hiker\Tracks\Concerns\HasResource;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    use HasFactory, HasResource;
    protected $fillable = [
        'name',
        'description',
        'pages',
    ];

    public function assignment() : HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->using(OrganizationUser::class)
            ->withPivot('role_id')
            ->withTimestamps();
    }

    public function files(): HasMany
    {
        return $this->hasMany(File::class);
    }

    public function fileCategories(): HasMany
    {
        return $this->hasMany(FileCategory::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function roles(): HasMany
    {
        return $this->hasMany(Role::class);
    }

    public function stockAssignments(): HasMany
    {
        return $this->hasMany(StockAssignment::class);
    }

    public function stockLots(): HasMany
    {
        return $this->hasMany(StockLot::class);
    }

    public function stockCategories(): HasMany
    {
        return $this->hasMany(StockCategory::class);
    }

    public function stockItems(): HasMany
    {
        return $this->hasMany(StockItem::class);
    }

    public function stockLocations(): HasMany
    {
        return $this->hasMany(StockLocation::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function currentUsers(): HasMany
    {
        return $this->hasMany(User::class, 'current_organization_id');
    }

    public function defaultUsers(): HasMany
    {
        return $this->hasMany(User::class, 'default_organization_id');
    }
}
