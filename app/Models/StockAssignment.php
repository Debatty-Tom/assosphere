<?php

namespace App\Models;

use Hiker\Tracks\Concerns\HasResource;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockAssignment extends Model
{
    use HasFactory, HasResource;

    public function stockLot() : BelongsTo
    {
        return $this->BelongsTo(StockLot::class);
    }

    public function projectEdition() : BelongsTo
    {
        return $this->belongsTo(ProjectEdition::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
}
