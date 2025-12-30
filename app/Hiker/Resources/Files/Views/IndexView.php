<?php

namespace App\Hiker\Resources\Files\Views;

use App\HasOrganization;
use App\Hiker\Resources\FileCategories\FileCategory;
use App\Hiker\Resources\Files\File;
use Hiker\Components\Actions\Action;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Card\Card;
use Hiker\Components\Card\Modifiers\CardPadding;
use Hiker\Components\DisplayFields\DisplayIconfield\DisplayIconfield;
use Hiker\Components\FileCard\FileCard;
use Hiker\Components\Header\Header;
use Hiker\Components\HStack\HStack;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\ResourceList\ResourceList;
use Hiker\Components\Section\Section;
use Hiker\Components\Tableview\ResourceTable;
use Hiker\Components\Text\Text;
use Hiker\Nodes\Views\Index as ResourceIndex;
use Hiker\Support\Filesize;
use Hiker\Tracks\Trips\Trip;

class IndexView extends ResourceIndex
{
    use HasOrganization;

    public function components(Trip $trip)
    {
        return [
            Layout::make([])
                ->fullWidth()
                ->sidebar()
                ->header([$this->getHeader($trip)])
                ->main($this->getTableview($trip))
                ->side($this->side())
        ];
    }

    protected function getHeader(Trip $trip): \Hiker\Views\Component
    {
        return Header::make()
            ->title($this->label())
            ->actions($this->getActions($trip));
    }

    protected function getTableview(Trip $trip): array
    {
        return [
            ResourceTable::make(File::class, $this->getCurrentOrganization(), 'files')
            ->setComponentId('index')
            ->keyBy($trip->resource()::newModel()->getKeyName())
            ->cta($trip->resource()::hasRoadmap('draft'))
            ->addUrl($this->getDraftUrl($trip))
            ->onAction('deleted_filter', [$this, 'setQuery'])
            ->query('deleted_filter', [$this, 'deleted_filter'])
            ->setQuery([
                'deleted_filter' => request()->input('index-deleted_filter'),
            ]),

//            ResourceList::make(File::class, new(File::class))
//                ->row(FileCard::class)
//                ->paginate(20)
//                ->each(function ($card, $file) {
//                    $card->path($file->fullpath)
//                        ->filename($file->label)
//                        ->actions($this->getFileActions($file))
//                        ->size(Filesize::bytesToHuman($file->size))
//                        ->date('Updated ' . $file->updated_at->diffForHumans());
//                })
//                ->rowsQuery(function ($table) {
//                    return \App\Models\File::query()
//                        ->whereHas('organization', function ($q) {
//                            $q->where('organization_id', $this->getCurrentOrganization()->id);
//                        });
//                })
//                ->rowsUrl(function ($file) {
//                    return route('hiker.client.resource.read', $file->parameters());
//                })
        ];
    }

    protected function getFileActions(File $file)
    {
        return [
            Action::make()
                ->flow($file, 'edit')
                ->label('Edit')
                ->icon('edit'),
            Action::make()
                ->flow($file, 'delete')
                ->label('Delete')
                ->icon('trash')
                ->modifiers(['danger']),
        ];
    }

    protected function side(): array
    {
        return [
            Section::make('Categories')
                ->components($this->getCategories())
                ->button(
                    Btn::make()->draft(new FileCategory)->label('New')
                )
        ];
    }

    protected function getCategories(): array
    {
        $components = [];

        $categories = $this->getCurrentOrganization()
            ->fileCategories()
            ->withCount('files')
            ->get();

        foreach ($categories as $category) {
            $components[] = Card::make([
                HStack::make()
                    ->components([
                        Text::make($category->name),
                        Text::make($category->files_count),
                    ])
            ])->padding(CardPadding::Tight);
        }

        return $components ?? [];
    }
}

