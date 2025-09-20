<?php

namespace App\Hiker\Resources\Talks\Forms;

use App\Models\Speaker;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Datepicker\Datepicker;
use Hiker\Components\Fields\Select\Select;
use Hiker\Components\Fields\Text\Text;
use Hiker\Components\Fields\Textarea\Textarea;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;
use Illuminate\Support\Collection;

class TalkForm extends Form
{
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return 'Talk';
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
            Step::make('Talk', 'talk')
                ->fields([
                    Text::make('Name', 'name'),
                    Textarea::make('Description', 'description'),
                    Textarea::make('Notes', 'notes'),
                    Select::make('Speaker', 'speaker_id')
                        ->placeholder('Select a speaker')
                        ->options($this->getSpeakerOptions()),
                ])
        ];
    }

    protected function getSpeakerOptions(): array
    {
        return Speaker::all()
            ->mapWithKeys(function (Speaker $speaker) {
                return [$speaker->id => $speaker->name];
            })
            ->toArray();
    }
}
