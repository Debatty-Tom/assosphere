<?php

namespace App\Hiker\Resources\Users\Attributes;

use App\Support\HasOrganization;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;

class Role extends Attribute
{
    use HasOrganization;

    public $key = 'role';
    public bool $orderable = false;

    public function title(): string
    {
        return __('attributes.users.role');
    }

    public function component($resource): Component
    {
        return Text::make(
            optional($resource->roleForOrganization(
                $this->getCurrentOrganization()->id
            ))->name
        )->icon('shield');
    }
}
