<?php

namespace App\Models;

use App\BelongsToOrganization;
use Hiker\Tracks\Concerns\HasResource;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Note extends Model implements BelongsToOrganization
{
    use HasResource, SoftDeletes;
    protected $fillable = [
        'title',
        'note',
    ];

    public function project() : BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function projectEdition() : BelongsTo
    {
        return $this->belongsTo(ProjectEdition::class);
    }

    public function User() : BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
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
