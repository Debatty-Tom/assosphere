<?php

namespace App\Support;

use Illuminate\Support\Carbon;

trait HasHumanDate
{
    protected function getDateHumanAttribute($resource)
    {
        if (! $resource->date){
            return $resource->start_date === $resource->end_date
                ? Carbon::parse($resource->start_date)->translatedFormat('j F Y')
                : __('attributes.project_editions.date_content', ['start' => Carbon::parse($resource->start_date)->translatedFormat('j F Y'), 'end' => Carbon::parse($resource->end_date)->translatedFormat('j F Y')]);
        }

        return Carbon::parse($resource->date)->translatedFormat('j F Y');
    }
}
