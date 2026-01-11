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
            self::Available => 'green',
            self::Booked => 'yellow',
            self::Sold => 'red',
        };
    }

    public function getTranslatedAvailability(): string
    {
        return match ($this) {
            self::Available => __('utils.availability.available'),
            self::Booked => __('utils.availability.booked'),
            self::Sold => __('utils.availability.sold'),
        };
    }
}
