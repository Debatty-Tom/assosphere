<?php

namespace App\Hiker\Resources\Speakers\Forms;

use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Select\Select;
use Hiker\Components\Fields\Text\Text;
use Hiker\Components\Fields\Textarea\Textarea;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class SpeakerForm extends Form
{
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return 'Speaker';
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
            Step::make('General info', 'general')
                ->fields([
                    Text::make('Name', 'name')->rules(['required']),
                    Textarea::make('Bio', 'bio')->rules(['required']),
                    Text::make('Website', 'url')->rules(['required'])->icon('link'),
                ]),
            Step::make('Contact info', 'contact')
                ->fields([
                    Text::make('Phone number', 'phone')
                        ->rules(['required'])
                        ->icon('phone'),
                    Text::make('E-mail address', 'email')
                        ->rules(['required'])
                        ->icon('mail')
                        ->rules(['required', 'email']),
                    Text::make('Origin', 'origin')
                        ->rules(['required'])
                        ->icon('pin'),
                    Select::make('Timezone', 'timezone')
                        ->placeholder('Select a timezone')
                        ->rules(['required'])
                        ->options([
                            'CST' => 'CST',
                            'GMT+4' => 'GMT+4',
                            'GMT' => 'GMT',
                            'GMT+10' => 'GMT+10',
                            'GMT-5' => 'GMT-5',
                            'CET' => 'CET',
                        ]),
                ])
        ];
    }
}
