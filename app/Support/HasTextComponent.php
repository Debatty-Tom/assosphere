<?php

namespace App\Support;

use Hiker\Components\HStack\HStack;
use Hiker\Components\Text\Text;

trait HasTextComponent
{
    protected function textComponent(string $title, $SecondItem, bool $isString = true)
    {
        return HStack::make([
            Text::make($title),
            $isString
                ? Text::make($SecondItem)
                : $SecondItem,
        ])->align('center');
    }
}
