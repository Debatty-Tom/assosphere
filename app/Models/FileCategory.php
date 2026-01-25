<?php

namespace App\Models;

use App\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FileCategory extends Model implements BelongsToOrganization
{

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(File::class);
    }

    public function getOrganizationId(): int
    {
        return $this->organization_id;
    }
}
