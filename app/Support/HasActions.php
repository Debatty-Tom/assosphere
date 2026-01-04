<?php

namespace App\Support;

use Hiker\Components\Btn\Btn;
use Hiker\Tracks\Trips\Trip;

trait HasActions
{
    protected function getActions(Trip $trip, bool $archive = false, array $params = []): array
    {
        $actions = [];

        $actions[] = Btn::make()
            ->flow($trip->resource(), 'edit')
            ->setComponentId($trip->resource()->key() . '-edit-btn')
            ->label('Edit')
            ->icon('edit')
            ->data($params)
            ->modifiers('primary');

        if ($archive) {
            if ($trip->resource()->model()->trashed()) {
                $actions[] = Btn::make()
                    ->flow($trip->resource(), 'restore')
                    ->setComponentId($trip->resource()->key().'-restore-btn')
                    ->label('Restore')
                    ->icon('archive')
                    ->modifiers('secondary');
            } else {
                $actions[] = Btn::make()
                    ->flow($trip->resource(), 'remove')
                    ->setComponentId($trip->resource()->key().'-archive-btn')
                    ->label('Archive')
                    ->icon('archive')
                    ->modifiers('secondary');
            }
        } else {
            $actions[] = Btn::make()
                ->flow($trip->resource(), 'remove')
                ->setComponentId($trip->resource()->key() . '-delete-btn')
                ->label('Delete')
                ->icon('trash')
                ->modifiers('secondary');
        }

        return $actions;
    }
}
