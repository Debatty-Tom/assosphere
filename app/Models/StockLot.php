<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockLot extends Model
{
    use HasFactory;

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
        return $this->belongsTo(StockItem::class);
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
