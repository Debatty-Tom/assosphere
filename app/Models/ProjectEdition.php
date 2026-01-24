<?php

namespace App\Models;

use App\BelongsToOrganization;
use Hiker\Tracks\Concerns\HasResource;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Whitecube\LaravelTimezones\Casts\TimezonedDatetime;

class ProjectEdition extends Model implements BelongsToOrganization
{
    use HasResource, SoftDeletes;
    protected $fillable = [
        'description',
        'date',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => TimezonedDatetime::class,
            'updated_at' => TimezonedDatetime::class,
        ];
    }

    public function project() : BelongsTo
    {
        return $this->belongsTo(Project::class)->withTrashed();
    }

    public function notes() : HasMany
    {
        return $this->hasMany(Note::class)->withTrashed();
    }

    public function assignments() : HasMany
    {
        return $this->hasMany(Assignment::class)->withTrashed();
    }

    public function stockAssignments() : HasMany
    {
        return $this->hasMany(StockAssignment::class)->withTrashed();
    }

    public function stockAlerts() : HasMany
    {
        return $this->hasMany(StockAlert::class)->withTrashed();
    }

    public function getOrganizationId(): int
    {
        return $this->project->organization_id;
    }
}
