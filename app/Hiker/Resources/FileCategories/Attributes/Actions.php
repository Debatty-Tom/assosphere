<?php

namespace App\Hiker\Resources\FileCategories\Attributes;

use App\Hiker\Resources\FileCategories\FileCategory;
use App\Support\ColorsEnum;
use Hiker\Components\Badge\Badge;
use Hiker\Components\Btn\Btn;
use Hiker\Components\HStack\HStack;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Actions extends Attribute
{
    public $key = 'actions';

    public bool $orderable = false;

    public function title(): string
    {
        return 'Actions';
    }

    public function component($resource): Component
    {
       return HStack::make([
           Btn::make()->flow(new FileCategory, 'edit')->icon('pencil')->data(['id' => $resource->id]),
           Btn::make()->flow(new FileCategory, 'remove')->icon('trash')->data(['id' => $resource->id]),
       ]);
    }
}
