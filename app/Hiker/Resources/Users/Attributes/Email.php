<?php

namespace App\Hiker\Resources\Users\Attributes;

use App\Support\HasOrganization;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class Email extends Attribute
{
    use HasOrganization;

    public $key = 'email';

    public function title(): string
    {
        return __('attributes.users.email');
    }

    public function component($resource): Component
    {
        return Text::make($resource->email);
    }

    public function orderQuery(Builder|Relation $query, string $direction): Builder|Relation
    {
        return $query
            ->where('organization_id', '=', $this->getCurrentOrganization()->id)
            ->orderBy('email', $direction);
    }
}
