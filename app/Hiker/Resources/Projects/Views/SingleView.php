<?php

namespace App\Hiker\Resources\Projects\Views;

use App\HasNote;
use App\HasTask;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Header\Header;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Layouts\TabbedLayout;
use Hiker\Components\Text\Text;
use Hiker\Nodes\Views\TabbedResourceView;
use Hiker\Tracks\Trips\Trip;

class SingleView extends TabbedResourceView
{
    /**
     * Return the tab label
     */
    public function label(): string
    {
        return $this->resource->name;
    }

    public function components(Trip $trip)
    {
        return [
            Layout::make()
                ->fullwidth()
                ->main([
                    ...$this->getHeader($trip),
                    TabbedLayout::make()
                        ->tabs($this->getLayoutTabs())
                ])
        ];
    }

    public function getHeader(Trip $trip): array
    {
        return [
            Header::make()->title($this->label())
                ->extras([Text::make($trip->resource()->description)])
                ->actions($this->getAction($trip)),
        ];
    }

    protected function getAction(Trip $trip): array
    {
        $buttons = [];

        $buttons[] = Btn::make()
            ->flow($trip->resource(), 'edit')
            ->setComponentId($trip->resource()->key().'-edit-btn')
            ->label('Edit')
            ->icon('edit')
            ->modifiers('primary');

        if ($trip->resource()->model()->trashed()) {
            $buttons[] = Btn::make()
                ->flow($trip->resource(), 'restore')
                ->setComponentId($trip->resource()->key().'-restore-btn')
                ->label('Restore')
                ->icon('archive')
                ->modifiers('secondary');
        } else {
            $buttons[] = Btn::make()
                ->flow($trip->resource(), 'remove')
                ->setComponentId($trip->resource()->key().'-archive-btn')
                ->label('Archive')
                ->icon('archive')
                ->modifiers('secondary');
            }

        return $buttons;
    }

    /**
     * Return the template's body tabs.
     *
     * @return array
     */
    public function tabs()
    {
        return [
            Tabs\ProjectMainTab::class,
            Tabs\ProjectTaskIndexTab::class,
            Tabs\ProjectNotesIndexTab::class,
        ];
    }

    public function header()
    {
        // TODO: Implement header() method.
    }
}
