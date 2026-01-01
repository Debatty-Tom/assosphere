<?php

namespace App\Hiker\Resources\Notes\Views;

use App\HasProjectEdition;
use App\Hiker\Resources\ProjectEditions\ProjectEdition;
use App\Hiker\Resources\Projects\Project;
use App\Models\Note;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Card\Card;
use Hiker\Components\Card\Modifiers\CardPadding;
use Hiker\Components\Header\Header;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Section\Section;
use Hiker\Components\Text\Text;
use Hiker\Nodes\ResourceTemplate;
use Hiker\Tracks\Trips\Trip;
use function Laravel\Prompts\text;

class SingleView extends ResourceTemplate
{
    use HasProjectEdition;
    /**
     * Return the tab label
     */
    public function label(): string
    {
        return $this->resource->model()->title;
    }

    /**
     * Return the template's components
     */
    public function components(Trip $trip): array
    {
        $note = $trip->resource()->model();

        return [
            Layout::make()
                ->sidebar()
                ->header($this->header($trip))
                ->main([
                    Text::make($note->note),
                ])
                ->side($this->side($note))
        ];
    }

    protected function header(Trip $trip): array
    {
        return [
            Header::make()
                ->title($this->label())
                ->actions($this->getActions($trip)),
        ];
    }

    protected function getActions(Trip $trip): array
    {
        return [
            Btn::make()
                ->flow($trip->resource(), 'edit')
                ->setComponentId($trip->resource()->key().'-edit-btn')
                ->label('Edit')
                ->icon('edit')
                ->modifiers('primary'),
            Btn::make()
                ->flow($trip->resource(), 'remove')
                ->setComponentId($trip->resource()->key().'-delete-btn')
                ->label('Delete')
                ->icon('trash')
                ->modifiers('secondary'),
        ];
    }

    protected function side(Note $note): array
    {
        $components = [];

        $components[] = Section::make('Author')
            ->components([
                Text::make($note->user->name),
            ]);

        if ($note->project) {
            $components[] = Section::make('Linked project')
                ->components([
                    Card::make([
                        Text::make($note->project->name),
                    ])
                        ->padding(CardPadding::Tight)
                        ->read(app(Project::class)->setModel($note->project))
                ]);
        }

        if ($note->projectEdition) {
            $components[] = Section::make('Linked project edition')
                ->components([
                    Card::make([
                        Text::make($this->getProjectEditionName($note->projectEdition)),
                    ])
                        ->padding(CardPadding::Tight)
                        ->read(app(ProjectEdition::class)->setModel($note->projectEdition))
                ]);
        }

        return $components;
    }
}
