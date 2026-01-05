<?php

namespace App\Support;

enum LotStatus:string
{
    case InStock = 'in stock';
    case ToBuy = 'to buy';

    public function getColor(): string
    {
        return match ($this) {
            self::InStock => 'green',
            self::ToBuy => 'red',
        };
    }
}
