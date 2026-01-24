<?php

namespace App\Models;

use App\BelongsToOrganization;
use Hiker\Tracks\Concerns\HasResource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockItem extends Model implements BelongsToOrganization
{
    use HasResource, SoftDeletes;
    protected $fillable = [
        'name',
    ];

    public function scopeForOrganization($query, int $organizationId)
    {
        return $query->where('organization_id', $organizationId);
    }

    public function stockCategory() : BelongsTo
    {
        return $this->belongsTo(StockCategory::class);
    }

    public function stockLots() : HasMany
    {
        return $this->hasMany(StockLot::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function stockAlerts() : HasMany
    {
        return $this->hasMany(StockAlert::class);
    }

    public function getOrganizationId(): int
    {
        return $this->organization_id;
    }
}
