<?php

namespace App\Models;

use App\BelongsToOrganization;
use App\Support\ColorsEnum;
use Hiker\Tracks\Concerns\HasResource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockCategory extends Model implements BelongsToOrganization
{
    use HasResource, SoftDeletes;
    protected $fillable = [
        'name',
        'color',
    ];

    protected $casts = [
        'expiration_date' => 'boolean',
        'color' => ColorsEnum::class
    ];

    public function stockItems() : HasMany
    {
        return $this->hasMany(StockItem::class);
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
