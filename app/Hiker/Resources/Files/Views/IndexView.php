<?php

namespace App\Hiker\Resources\Files\Views;

use App\HasOrganization;
use App\HasResourceTable;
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
    use HasOrganization, HasResourceTable;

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
            ResourceTable::make(File::class)
            ->setComponentId('index')
            ->keyBy($trip->resource()::newModel()->getKeyName())
            ->cta($trip->resource()::hasRoadmap('draft'))
            ->addUrl($this->getDraftUrl($trip))
            ->onAction('deleted_filter', [$this, 'setQuery'])
            ->query('deleted_filter', [$this, 'deleted_filter'])
            ->setQuery([
                'deleted_filter' => request()->input('index-deleted_filter'),
            ]),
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
        return [
            ResourceTable::make(FileCategory::class)
                ->setComponentId('file-category-index')
                ->keyBy(FileCategory::class::newModel()->getKeyName())
                ->cta(FileCategory::class::hasRoadmap('draft'))
                ->addUrl($this->getDraftUrlFromResource(new FileCategory))
                ->onAction('deleted_filter', [$this, 'setQuery'])
                ->query('deleted_filter', [$this, 'deleted_filter'])
                ->setQuery([
                    'deleted_filter' => request()->input('index-deleted_filter'),
                ])
        ];
    }
}

