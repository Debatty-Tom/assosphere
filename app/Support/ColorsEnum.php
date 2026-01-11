<?php

namespace App\Support;

enum ColorsEnum: string
{
    case Red = 'red';
    case Green = 'green';
    case Purple = 'purple';
    case Yellow = 'yellow';
    case Blue = 'blue';

    public function getTranslatedColor(): string
    {
        return match ($this) {
            self::Red => __('utils.colors.red'),
            self::Green => __('utils.colors.green'),
            self::Purple => __('utils.colors.purple'),
            self::Yellow => __('utils.colors.yellow'),
            self::Blue => __('utils.colors.blue'),
        };
    }
}
