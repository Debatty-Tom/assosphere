<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockAssignment extends Model
{
    use HasFactory;

    public function stockLots() : HasMany
    {
        return $this->hasMany(StockLot::class);
    }

    public function projectEdition() : BelongsTo
    {
        return $this->belongsTo(ProjectEdition::class);
    }
}
