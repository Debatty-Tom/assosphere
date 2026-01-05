<?php

namespace App\Hiker\Resources\Users\Attributes;

use App\Support\HasOrganization;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Storage;

class Name extends Attribute
{
    use HasOrganization;

    public $key = 'name';

    public function title(): string
    {
        return __('attributes.users.name');
    }

    public function component($resource): Component
    {
        return Text::make($resource->name)
            ->image(Storage::url('users/user-1.webp'));
    }

    public function orderQuery(Builder|Relation $query, string $direction): Builder|Relation
    {
        return $query
            ->where('organization_id', '=', $this->getCurrentOrganization()->id)
            ->orderBy('name', $direction);
    }
}
