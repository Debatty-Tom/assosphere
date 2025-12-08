<?php

namespace App;

use Illuminate\Support\Carbon;

trait HasHumanDate
{
    protected function getDateHumanAttribute($resource)
    {
        return Carbon::parse($resource->date)->translatedFormat('j F Y');
    }
}
