<?php

namespace App;

use App\Hiker\Resources\Projects\Views\Tabs\ProjectEditionTaskIndexTab;
use App\Hiker\Resources\Tasks\Task;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Btn\Modifiers\BtnSize;
use Hiker\Components\Card\Card;
use Hiker\Components\Card\Modifiers\CardPadding;
use Hiker\Components\HStack\HStack;
use Hiker\Components\Text\Text;
use Illuminate\Database\Eloquent\Model;
use phpDocumentor\Reflection\Types\True_;

trait HasTask
{
    public function getResourceTasks(Model $resource, $type = TaskType::Project)
    {
        $notesComponents = [];

        $resource->assignments = $resource->assignments ?? [];

        if ($type === TaskType::Project) {
            $assignments = $resource->assignments->where('project_id', $resource->id);
        } else {
            $assignments = $resource->assignments->where('project_edition_id', $resource->id);
        }

        $assignments = $assignments
            ->filter(fn ($a) => $a->task)
            ->groupBy('task_id')
            ->map(fn ($group) => $group->first());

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
                    ->label('See All')
            ])->justify('center')->align('center');
        }

        return $notesComponents ?? [];
    }
}
