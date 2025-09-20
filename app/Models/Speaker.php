<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Speaker extends Model
{
    public function talk(): HasOne
    {
        return $this->hasOne(Talk::class);
    }
}
