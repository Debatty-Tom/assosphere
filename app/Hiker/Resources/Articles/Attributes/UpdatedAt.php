<?php

namespace App\Hiker\Resources\Articles\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;

class UpdatedAt extends Attribute
{
    public $key = 'updated_at';

    public function title()
    {
        return 'Updated at';
    }

    public function component($resource)
    {
        return Text::make($resource->updated_at->format('d/m/Y H:i'));
    }

    public function orderQuery($query, $direction) {
        return $query->orderBy('updated_at', $direction);
    }
}
