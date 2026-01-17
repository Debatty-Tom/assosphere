<?php

namespace App\Support;

use Hiker\Components\Fields\Checklist\Checklist;

trait HasAssignedUsers
{
    use HasOrganization;
    protected function getUserFields(bool $isArray = true, string $label = 'Select the users you want to assign the task to:'): array|Checklist
    {
        $field = Checklist::make($label, 'assigned_to')
            ->options($this->getOrganizationUsers())
            ->rules(['required']);

        if ($isArray) {
            return [$field];
        }

        return $field;
    }
}
