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
            return Btn::make()->draft(new Role)->label(__('utils.buttons.new'));
        }

        if ($edit){
            return Select::make(__('utils.user_select.role.title'), 'role')
                ->placeholder(__('utils.user_select.role.update'))
                ->options($roles);
        }

        return Select::make('Role', 'role')
            ->placeholder(__('utils.user_select.role.save'))
            ->options($roles)
            ->rules(['required']);
    }
}
