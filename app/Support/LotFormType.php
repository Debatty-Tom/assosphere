<?php

namespace App\Support;

enum LotFormType: string
{
    case ProjectEdition = 'project_edition';
    case StockLot = 'stock_lot';
    case Other = 'other';
}
