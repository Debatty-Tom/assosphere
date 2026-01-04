<?php

namespace App\Support;

use App\Hiker\Resources\Roles\Role;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Fields\Select\Select;

trait HasUserForm
{
    use HasOrganization;

    protected function getOrganizationRoles(): array
    {
        return $this->getCurrentOrganization()->roles()->pluck('name', 'id')->toArray();
    }

    protected function getRolesField($edit = false)
    {
        $roles = $this->getOrganizationRoles();

        if (empty($roles)){
            return Btn::make()->draft(new Role)->label('New role');
        }

        if ($edit){
            return Select::make('Role', 'role')
                ->placeholder('Select a role if you want to edit')
                ->options($roles);
        }

        return Select::make('Role', 'role')
            ->placeholder('Select a role for this user')
            ->options($roles)
            ->rules(['required']);
    }
}
