<?php

namespace App\Models;

use App\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockAlert extends Model implements BelongsToOrganization
{
    use SoftDeletes;

    protected $fillable = [
        'type',
        'stock_item_id',
        'organization_id',
        'stock_lot_id',
        'project_edition_id',
    ];

    public function projectEdition(): BelongsTo
    {
        return $this->belongsTo(ProjectEdition::class);
    }

    public function stockItem(): BelongsTo
    {
        return $this->belongsTo(StockItem::class);
    }

    public function stockLot(): BelongsTo
    {
        return $this->belongsTo(StockLot::class);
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
