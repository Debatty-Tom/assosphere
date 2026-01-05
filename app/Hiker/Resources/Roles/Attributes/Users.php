<?php

namespace App\Hiker\Resources\Roles\Attributes;

use App\Support\HasOrganization;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class Users extends Attribute
{
    use HasOrganization;

    public $key = 'users';

    public bool $orderable = false;

    public function title(): string
    {
        return __('attributes.roles.users');
    }

    public function eagerLoad(Builder|Relation $query): void
    {
        $organizationId = $this->getCurrentOrganization()->id;

        $query->withCount([
            'organizationUsers as users_count' => function ($q) use ($organizationId) {
                $q->where('organization_id', $organizationId);
            },
        ]);
    }

    public function component($resource): Component
    {
        return Text::make($resource->users_count ?? null)->icon('users');
    }
}
