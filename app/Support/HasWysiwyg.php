<?php

namespace App\Support;

use Hiker\Components\Fields\Wysiwyg\Tools\Blockquote;
use Hiker\Components\Fields\Wysiwyg\Tools\Bold;
use Hiker\Components\Fields\Wysiwyg\Tools\BulletList;
use Hiker\Components\Fields\Wysiwyg\Tools\Heading;
use Hiker\Components\Fields\Wysiwyg\Tools\Italic;
use Hiker\Components\Fields\Wysiwyg\Tools\Link;
use Hiker\Components\Fields\Wysiwyg\Tools\OrderedList;
use Hiker\Components\Fields\Wysiwyg\Wysiwyg;

trait HasWysiwyg
{
    protected function getFeaturedWysiwig(string $label = 'Description', string $attribute = 'description'): Wysiwyg
    {
        return Wysiwyg::make($label, $attribute)
            ->features([
                Blockquote::make(),
                Bold::make(),
                Italic::make(),
                Heading::make(),
                Link::make(),
                BulletList::make(),
                OrderedList::make(),
            ])
            ->saveAsMarkdown()
            ->rules(['required']);
    }
}
