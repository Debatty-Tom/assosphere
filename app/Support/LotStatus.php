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

    public function getTranslatedStatus(): string
    {
        return match ($this) {
            self::InStock => __('utils.lot_status.in_stock'),
            self::ToBuy => __('utils.lot_status.to_buy'),
        };
    }
}
