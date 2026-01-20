<?php

namespace App\Hiker\Resources\Users\Views;

use App\Hiker\Resources\Files\File;
use App\Hiker\Resources\Notes\Note;
use App\Hiker\Resources\Tasks\Task;
use App\Models\User;
use App\Support\HasActions;
use App\Support\HasOrganization;
use App\Support\HasResourceTable;
use Carbon\CarbonInterface;
use Hiker\Components\Badge\Badge;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Grid\Area;
use Hiker\Components\Header\Header;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Section\Section;
use Hiker\Components\Tableview\ResourceTable;
use Hiker\Components\Text\Text;
use Hiker\Nodes\ResourceTemplate;
use Hiker\Tracks\Trips\Trip;
use Illuminate\Support\Facades\Storage;

class SingleView extends ResourceTemplate
{
    use HasOrganization, HasActions, HasResourceTable;

    /**
     * Return the tab label
     */
    public function label(): string
    {
        return $this->resource->model()->name;
    }

    /**
     * Return the template's components
     */
    public function components(Trip $trip): array
    {
        $user = $this->resource->model();

        return [
            Layout::make()
                ->area('header', function (Area $area) {
                    $area->columns(1, 12)->row(1);
                    $area->tablet()->columns(1, 12)->row(1);
                })
                ->area('main', function (Area $area) {
                    $area->columns(1, 12)->row(2);
                    $area->tablet()->columns(1, 12)->row(2);
                })
                ->header($this->header($user, $trip))
                ->main([
                    Section::make('Taches')
                        ->components([
                            ResourceTable::make(Task::class)
                                ->setComponentId('index')
                                ->keyBy($trip->resource()::newModel()->getKeyName())
                                ->cta($trip->resource()::hasRoadmap('draft'))
                                ->addUrl($this->getDraftUrlFromResource(new Task))
                                ->rowsQuery(function ($table) use ($trip) {
                                    return $table->prepareResourceQuery()
                                        ->whereHas('assignments', function ($q) use ($trip) {
                                            $q->where('organization_id', $this->getCurrentOrganization()->id);
                                            $q->where('user_id', $trip->resource()->id);
                                        });
                                })
                                ->onAction('deleted_filter', [$this, 'setQuery'])
                                ->query('deleted_filter', [$this, 'deleted_filter'])
                                ->setQuery([
                                    'deleted_filter' => request()->input('index-deleted_filter'),
                                ]),
                        ]),
                    Section::make('Notes')
                        ->components([
                            ResourceTable::make(Note::class)
                                ->setComponentId('index')
                                ->keyBy($trip->resource()::newModel()->getKeyName())
                                ->cta($trip->resource()::hasRoadmap('draft'))
                                ->addUrl($this->getDraftUrlFromResource(new Note))
                                ->rowsQuery(function ($table) use ($trip) {
                                    return $table->prepareResourceQuery()
                                        ->where('organization_id', $this->getCurrentOrganization()->id)
                                        ->where('author_id', $trip->resource()->id);
                                })
                                ->onAction('deleted_filter', [$this, 'setQuery'])
                                ->query('deleted_filter', [$this, 'deleted_filter'])
                                ->setQuery([
                                    'deleted_filter' => request()->input('index-deleted_filter'),
                                ]),
                        ]),
                ])
        ];
    }

    protected function header(User $user, Trip $trip): array
    {
        $createdAt = $this->resource
            ->organisationUserForOrganization($this->getCurrentOrganization()->id)
            ->pivot->created_at;

        $time = $createdAt->diffForHumans(now(), CarbonInterface::DIFF_ABSOLUTE);

        return [
            Header::make()
                ->image(Storage::url('users/user-1.webp'))
                ->title($user->name)
                ->extras([
                    $this->roleField(),
                    Text::make(__('views.users.created_at', ['time' => $time]))->icon('user')
                ])
                ->actions($this->getActions($trip))
        ];
    }
    protected function roleField(): Text
    {
        $role = $this->resource->roleForOrganization($this->getCurrentOrganization()->id);

        return Text::make($role->name)->icon('shield');
    }
}
