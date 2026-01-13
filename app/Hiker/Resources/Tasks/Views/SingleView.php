<?php

namespace App\Hiker\Resources\Tasks\Views;

use App\Hiker\Resources\ProjectEditions\ProjectEdition;
use App\Hiker\Resources\Projects\Project;
use App\Hiker\Resources\StockLots\StockLot;
use App\Models\Task;
use App\Support\HasActions;
use App\Support\HasProjectEdition;
use App\Support\TaskStatus;
use Hiker\Components\Badge\Badge;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Card\Card;
use Hiker\Components\Card\Modifiers\CardPadding;
use Hiker\Components\Header\Header;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Section\Section;
use Hiker\Components\Text\Text;
use Hiker\Nodes\ResourceTemplate;
use Hiker\Tracks\Trips\Trip;

class SingleView extends ResourceTemplate
{
    use HasProjectEdition, HasActions;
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
        $task = $trip->resource()->model();

        return [
            Layout::make()
                ->fullWidth()
                ->sidebar()
                ->header($this->header($trip))
                ->main([
                    Text::make(str($task->description ?? null)->typography()),
                ])
                ->side($this->side($task, $trip))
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

    protected function side(Task $task, Trip $trip): array
    {
        return array_filter([
            $this->statusSection($task, $trip),
            $this->assignedBySection($task),
            $this->assignedUsersSection($task),
            $this->projectSection($task),
            $this->projectEditionSection($task),
        ]);
    }

    protected function statusSection(Task $task, Trip $trip): Section
    {
        $status = TaskStatus::from($task->status);
        return Section::make(__('views.tasks.status'))
                    ->components([
                        Badge::make()
                            ->label($status->getTranslatedStatus())
                            ->modifiers([$status->getStatusColor(), 'pill']),
                        $this->completeTask($task, $trip),
                    ]);
    }

    protected function completeTask(Task $task, Trip $trip): Btn|null
    {
        return $task->status === TaskStatus::Pending->value
                ? $this->getCompleteButton($task, $trip)
                : null;
    }

    protected function getCompleteButton(Task $task, Trip $trip): Btn
    {
        $allHaveStockLot = $task->assignments->every(
            fn ($assignment) => ! is_null($assignment->stock_lot_id)
        );

        if ($allHaveStockLot) {
            $lotId = $task->assignments->first()->stock_lot_id;

            return Btn::make()
                ->label(__('views.tasks.complete'))
                ->flow(new StockLot, 'buy')
                ->data(['lot' => $lotId]);
        }

        return Btn::make()
            ->label(__('views.tasks.complete'))
            ->flow($trip->resource(), 'complete');
    }

    protected function assignedUsersSection(Task $task): ?Section
    {
        if ($task->assignments->isEmpty()) {
            return null;
        }

        return Section::make(__('views.tasks.assigned_to'))
            ->components(
                $task->assignments
                    ->map(fn ($assignment) =>
                    Text::make($assignment->user->name)
                    )
                    ->toArray()
            );
    }

    protected function assignedBySection(Task $task): ?Section
    {
        $assignment = $task->assignments->first();

        if (!$assignment?->assignedBy) {
            return null;
        }

        return Section::make(__('views.tasks.assigned_by'))
            ->components([
                Text::make($assignment->assignedBy->name),
            ]);
    }

    protected function projectSection(Task $task): ?Section
    {
        $project = $this->getLinkedProject($task);

        if (! $project) {
            return null;
        }
        return Section::make(__('views.tasks.linked.project'))
            ->components([
                Card::make([
                    Text::make($project->name),
                ])
                    ->padding(CardPadding::Tight)
                    ->read(app(Project::class)->setModel($project))
            ]);
    }

    protected function projectEditionSection(Task $task): ?Section
    {
        $projectEdition = $this->getLinkedProjectEdition($task);

        if (! $projectEdition) {
            return null;
        }

        return Section::make(__('views.tasks.linked.edition'))
            ->components([
                Card::make([
                    Text::make(
                        $this->getProjectEditionName($projectEdition)
                    ),
                ])
                    ->padding(CardPadding::Tight)
                    ->read(app(ProjectEdition::class)->setModel($projectEdition))
            ]);
    }

    protected function getLinkedProject(Task $task): ?\App\Models\Project
    {
        return $task->assignments
            ->pluck('project')
            ->filter()
            ->first();
    }

    protected function getLinkedProjectEdition(Task $task): ?\App\Models\ProjectEdition
    {
        return $task->assignments
            ->pluck('projectEdition')
            ->filter()
            ->first();
    }


}
