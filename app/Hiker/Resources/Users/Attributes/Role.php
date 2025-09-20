<?php

namespace App\Hiker\Resources\Users\Attributes;

use Hiker\Components\Text\Text;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;

class Role extends Attribute
{
    public $key = 'role';
    public bool $orderable = false;

    public function title(): string
    {
        return 'Role';
    }

    public function eagerLoad(Builder $query): void
    {
        $query->with('role');
    }

    public function component($resource): Component
    {
        return Text::make($resource->role->name)->icon('shield');
    }
}
