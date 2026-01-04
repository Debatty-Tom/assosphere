<?php

namespace App\Support;

use App\Models\StockAlert;
use App\Models\StockLot;
use Carbon\Carbon;
use Hiker\Components\Card\Card;
use Hiker\Components\HStack\HStack;
use Hiker\Components\Icon\Icon;
use Hiker\Components\Text\Text;
use Hiker\Components\VStack\VStack;

trait HasAlert
{
    protected function alertCard(StockAlert $alert, bool $small = false): Card
    {
        $data = $this->getAlertCardData($alert);

        return Card::make([
            HStack::make([
                $data['icon'],
                VStack::make([
                    Text::make($data['title']),
                    Text::make($data['description']),
                ]),
            ])->justify('start'),
        ])->css(['background-color' => $data['bg-color'], 'color' => $data['color'], 'width' => '100%', 'max-width' => $small ? '100%' : '33%']);
    }

    protected function getAlertCardData(StockAlert $alert): array
    {
        $data = [];
        $itemCount = 0;

        $type = $alert->type;
        $stockLot = $alert->stockLot;
        $stockItem = $alert->stockItem;

        if ($type === AlertType::Item->value) {
            foreach (StockLot::where('stock_item_id', $stockItem->id)->get() as $lot) {
                $itemCount += $lot->quantity;
            }

            $data['title'] = 'Low stock';
            $data['description'] = 'There is only ' . $itemCount . ' ' . $stockItem->name;
            $data['icon'] = Icon::make('box');
            $data['color'] = '#1447E6';
            $data['bg-color'] = '#BEDBFF';
        } elseif ($type === AlertType::Expiration->value) {
            $data['title'] = 'Nearly expired items';
            $data['description'] = $stockLot->quantity . ' of ' . $stockLot->stockItem->stockCategory->name . ' expire in ' . Carbon::parse($stockLot->expiration_date)->diffForHumans();
            $data['icon'] = Icon::make("alert-circle");
            $data['color'] = '#C10007';
            $data['bg-color'] = '#FFC9C9';
        } elseif ($type === AlertType::ProjectEdition->value) {
            $data['title'] = 'Missing items';
            $data['description'] = 'There is still ' . $stockLot->quantity . ' ' . $stockLot->stockItem->name . ' to buy';
            $data['icon'] = Icon::make('alert-circle');
            $data['color'] = '#A65F00';
            $data['bg-color'] = '#FEFCE8';
        }

        return $data;
    }
}
