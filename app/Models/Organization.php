<?php

namespace App\Models;

use Hiker\Components\Fields\HasMany\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Organization extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'pages',
    ];

    public function user() : HasMany
    {
        return $this->hasMany(User::class);
    }
    public function assignment() : HasMany
    {
        return $this->hasMany(Assignment::class);
    }
}
