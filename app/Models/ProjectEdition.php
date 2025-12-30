<?php

namespace App\Models;

use Hiker\Tracks\Concerns\HasResource;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Whitecube\LaravelTimezones\Casts\TimezonedDatetime;

class ProjectEdition extends Model
{
    use HasResource;
    protected $fillable = [
        'description',
        'date',
    ];

    protected function casts(): array
    {
        return [
            'date' => TimezonedDatetime::class,
            'created_at' => TimezonedDatetime::class,
            'updated_at' => TimezonedDatetime::class,
        ];
    }

    public function project() : BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function notes() : HasMany
    {
        return $this->hasMany(Note::class);
    }

    public function assignments() : HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function stockAssignments() : HasMany
    {
        return $this->hasMany(StockAssignment::class);
    }

    public function stockAlerts() : HasMany
    {
        return $this->hasMany(StockAlert::class);
    }
}
