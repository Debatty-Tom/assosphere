<?php

namespace App\Hiker\Resources\Roles\Attributes;

use App\HasOrganization;
use Hiker\Components\Text\Text;
use Illuminate\Database\Eloquent\Builder;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Relations\Relation;

class Users extends Attribute
{
    use HasOrganization;

    public $key = 'users';

    public function title(): string
    {
        return 'Users';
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

    public function orderQuery(Builder|Relation $query, string $direction): Builder|Relation
    {
        return $query
            ->leftJoin('organization_user', 'organization_user.role_id', '=', 'roles.id')
            ->where('organization_user.organization_id', $this->getCurrentOrganization()->id)
            ->select('roles.*')
            ->groupBy('roles.id')
            ->orderByRaw('COUNT(organization_user.user_id) ' . $direction);
    }

}
