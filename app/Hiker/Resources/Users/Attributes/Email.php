<?php

namespace App\Hiker\Resources\Users\Attributes;

use Hiker\Components\Text\Text;
use Illuminate\Database\Eloquent\Builder;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;

class Email extends Attribute
{
    public $key = 'email';

    public function title(): string
    {
        return 'Email';
    }

    public function component($resource): Component
    {
        return Text::make($resource->email);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('email', $direction);
    }
}
