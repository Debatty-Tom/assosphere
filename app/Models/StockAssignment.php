<?php

namespace App\Models;

use Hiker\Tracks\Concerns\HasResource;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockAssignment extends Model
{
    use HasFactory, HasResource, SoftDeletes;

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
