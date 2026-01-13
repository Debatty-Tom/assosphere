<?php

namespace App\Models;

use Hiker\Tracks\Concerns\HasResource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Assignment extends Model
{
    use HasResource, SoftDeletes;

    protected $fillable = [
        'user_id',
        'task_id',
        'assigned_by',
        'project_edition_id',
        'project_id',
        'stock_lot_id',
    ];

    protected $table = 'assignments';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }
    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
    public function projectEdition(): BelongsTo
    {
        return $this->belongsTo(ProjectEdition::class);
    }
    public function stockLot(): BelongsTo
    {
        return $this->belongsTo(StockLot::class);
    }
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
}
