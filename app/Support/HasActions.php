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
            ->label(__('utils.buttons.edit'))
            ->icon('edit')
            ->data($params)
            ->modifiers('primary');

        if ($archive) {
            if ($trip->resource()->model()->trashed()) {
                $actions[] = Btn::make()
                    ->flow($trip->resource(), 'restore')
                    ->setComponentId($trip->resource()->key().'-restore-btn')
                    ->label(__('utils.buttons.restore'))
                    ->icon('archive')
                    ->modifiers('secondary');
            } else {
                $actions[] = Btn::make()
                    ->flow($trip->resource(), 'remove')
                    ->setComponentId($trip->resource()->key().'-archive-btn')
                    ->label(__('utils.buttons.archive'))
                    ->icon('archive')
                    ->modifiers('secondary');
            }
        } else {
            $actions[] = Btn::make()
                ->flow($trip->resource(), 'remove')
                ->setComponentId($trip->resource()->key() . '-delete-btn')
                ->label(__('utils.buttons.delete'))
                ->icon('trash')
                ->modifiers('secondary');
        }

        return $actions;
    }
}
