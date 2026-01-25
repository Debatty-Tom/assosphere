<?php

namespace App\Models;

use App\BelongsToOrganization;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockLocation extends Model implements BelongsToOrganization
{
    use SoftDeletes;
    protected $fillable = [
        'name',
    ];
    public function stockLots() : HasMany
    {
        return $this->hasMany(StockLot::class);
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
