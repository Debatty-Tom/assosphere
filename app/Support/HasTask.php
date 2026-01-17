<?php

namespace App\Support;

use App\Hiker\Resources\Projects\Views\Tabs\ProjectEditionTaskIndexTab;
use App\Hiker\Resources\Tasks\Task;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Btn\Modifiers\BtnSize;
use Hiker\Components\Card\Card;
use Hiker\Components\Card\Modifiers\CardPadding;
use Hiker\Components\HStack\HStack;
use Hiker\Components\Text\Text;
use Illuminate\Database\Eloquent\Model;

trait HasTask
{
    public function getResourceTasks(Model $resource, $type = TaskType::Project)
    {
        $notesComponents = [];

        $assignments = $resource->assignments ?? [];

        if ($type === TaskType::Project) {
            $assignments = $assignments->where('project_id', $resource->id);
        } else {
            $assignments = $assignments->where('project_edition_id', $resource->id);
        }

        $assignments = $assignments
            ->filter(fn ($a) => $a->task)
            ->groupBy('task_id')
            ->map(fn ($group) => $group->first());

        if (count($assignments) === 0) {
            return [
                HStack::make([
                    Text::make(__('utils.no_resource.task')),
                ])->justify('center'),
            ];
        }

        $index = 0;
        $shouldDisplaySeeMore = false;

        foreach ($assignments as $assignment) {
            $index++;

            if ($index > 3) {
                $shouldDisplaySeeMore = true;
                continue;
            }

            $notesComponents[] = Card::make([
                Text::make($assignment->task->title),
            ])
                ->padding(CardPadding::Tight)
                ->read(app(Task::class)->setModel($assignment->task));
        }

        if ($shouldDisplaySeeMore) {
            $notesComponents[] = HStack::make([
                Btn::make()
                    ->size(BtnSize::Regular)
                    ->label(__('utils.buttons.see_all'))
            ])->justify('center')->align('center');
        }

        return $notesComponents ?? [];
    }
}
