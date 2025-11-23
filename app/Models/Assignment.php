<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Assignment extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function todo(): BelongsTo
    {
        return $this->belongsTo(Todo::class);
    }
    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
}
