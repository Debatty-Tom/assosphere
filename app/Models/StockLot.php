<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockLot extends Model
{
    use SoftDeletes;

    protected $casts = [
        'expiration_date' => 'datetime',
    ];

    protected $fillable = [
        'name',
        'quantity',
        'expiration_date',
    ];
    public function stockLocation() : BelongsTo
    {
        return $this->belongsTo(StockLocation::class);
    }

    public function stockItem() : BelongsTo
    {
        return $this->belongsTo(StockItem::class)->withTrashed();
    }

    public function stockAssignment() : BelongsTo
    {
        return $this->belongsTo(StockAssignment::class);
    }

    public function stockAlerts() : HasMany
    {
        return $this->hasMany(StockAlert::class);
    }
}
