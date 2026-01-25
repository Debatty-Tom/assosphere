<?php

namespace App\Models;

use App\BelongsToOrganization;
use App\Support\LotAvailability;
use App\Support\LotStatus;
use Brick\Money\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockLot extends Model implements BelongsToOrganization
{
    use SoftDeletes;

    protected $casts = [
        'expiration_date' => 'datetime',
        'availability' => LotAvailability::class,
        'status' => LotStatus::class,
        'price' => Money::class,
    ];

    protected $fillable = [
        'name',
        'quantity',
        'expiration_date',
    ];

    public function scopeAvailable($query)
    {
        return $query->where('availability', LotAvailability::Available->value)
            ->whereDoesntHave('stockAssignment');
    }

    public function stockLocation() : BelongsTo
    {
        return $this->belongsTo(StockLocation::class);
    }

    public function stockItem() : BelongsTo
    {
        return $this->belongsTo(StockItem::class)->withTrashed();
    }

    public function stockAssignment() : HasOne
    {
        return $this->hasOne(StockAssignment::class);
    }

    public function stockAlerts() : HasMany
    {
        return $this->hasMany(StockAlert::class);
    }

    public function assignment() : HasOne
    {
        return $this->hasOne(Assignment::class);
    }

    public function getOrganizationId(): int
    {
        return $this->organization_id;
    }
}
