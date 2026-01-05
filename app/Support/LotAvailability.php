<?php

namespace App\Support;

enum LotAvailability: string
{
    case Available = 'available';
    case Booked = 'booked';
    case Sold = 'sold';

    public function getColor(): string
    {
        return match ($this) {
            self::Available => 'blue',
            self::Booked => 'yellow',
            self::Sold => 'red',
        };
    }
}
