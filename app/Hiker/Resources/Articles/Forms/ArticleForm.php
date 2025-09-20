<?php

namespace App\Hiker\Resources\Articles\Forms;

use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Text\Text;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;
use Hiker\Components\Fields\Textarea\Textarea;

class ArticleForm extends Form
{
    /**
     * Get the form's subject line
     *
     * @return string
     */
    public function subject()
    {
        //
    }

    /**
     * Get the form's steps
     *
     * @param \Hiker\Tracks\Baggage $bag
     * @return array
     */
    public function steps(Baggage $bag)
    {
        return [
            Step::make('Article', 'step_one')
                ->fields([
                    Text::make('Title', 'title'),
                    Textarea::make('Content', 'content'),
                ])
        ];
    }
}
