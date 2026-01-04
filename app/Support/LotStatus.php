<?php

namespace App\Support;

enum LotStatus:string
{
    case InStock = 'in stock';
    case ToBuy = 'to buy';
}
