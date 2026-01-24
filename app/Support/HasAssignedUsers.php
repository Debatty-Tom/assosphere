<?php

namespace App\Support;

use Hiker\Components\Fields\Checklist\Checklist;
use Hiker\Tracks\Baggage;

trait HasAssignedUsers
{
    use HasOrganization;
    protected function getUserFields(Baggage $bag, bool $isArray = true, ?string $label = null): array|Checklist
    {
        $label = $label ?? __('forms.tasks.task_form.step_two.label');
        $field = Checklist::make($label, 'assigned_to')
            ->options($this->getOrganizationUsers())
            ->rules(['required'])
            ->default($bag->assigned_to ?? null);

        if ($isArray) {
            return [$field];
        }

        return $field;
    }
}
