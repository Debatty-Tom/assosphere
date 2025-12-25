<?php

namespace App\Hiker\Resources\Roles\Attributes;

use App\HasOrganization;
use Hiker\Components\Text\Text;
use Illuminate\Database\Eloquent\Builder;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;

class Users extends Attribute
{
    use HasOrganization;

    public $key = 'users';

    public function title(): string
    {
        return 'Users';
    }

//    public function eagerLoad(Builder $query): void
//    {
//        $query->withCount('users');
//    }

    public function component($resource): Component
    {
        return Text::make($resource->users_count)->icon('users');
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('users_count', $direction);
    }
}
