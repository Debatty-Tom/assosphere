<?php

namespace App\Support;

use App\Models\StockAlert;
use App\Models\StockLot;
use Carbon\Carbon;
use Hiker\Components\Card\Card;
use Hiker\Components\Card\Modifiers\CardPadding;
use Hiker\Components\HStack\HStack;
use Hiker\Components\Icon\Icon;
use Hiker\Components\Text\Text;
use Hiker\Components\VStack\VStack;

trait HasAlert
{
    protected function alertCard(StockAlert $alert, bool $small = false): Card
    {
        $data = $this->getAlertCardData($alert);

        $card = Card::make([
            HStack::make([
                $data['icon'],
                VStack::make([
                    Text::make($data['title']),
                    Text::make($data['description']),
                ]),
            ])->justify('start'),
        ])
            ->padding(CardPadding::Tight)
            ->css([
                'background-color' => $data['bg-color'],
                'color' => $data['color'],
                'width' => '100%',
                'max-width' => $small ? '100%' : 'clamp(250px, 30%, 600px)',
            ]);

        if ($resource = $alert->readableResource()) {
            $card->read($resource);
        }

        return $card;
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

            $data['title'] = __('utils.alerts.low_stock.title');
            $data['description'] = __('utils.alerts.low_stock.description', ['item_count' => $itemCount, 'name' => $stockItem->name]);
            $data['icon'] = Icon::make('box');
            $data['color'] = '#1447E6';
            $data['bg-color'] = '#BEDBFF';
        } elseif ($type === AlertType::Expiration->value) {
            $data['title'] = __('utils.alerts.expiration.title');
            $data['description'] = __('utils.alerts.expiration.description', [
                'quantity' => $stockLot->quantity,
                'name' => $stockLot->stockItem->name,
                'expiration_date' => Carbon::parse($stockLot->expiration_date)->diffForHumans()
            ]);
            $data['icon'] = Icon::make("alert-circle");
            $data['color'] = '#C10007';
            $data['bg-color'] = '#FFC9C9';
        } elseif ($type === AlertType::ProjectEdition->value) {
            $data['title'] = __('utils.alerts.project_edition.title');
            $data['description'] = __('utils.alerts.project_edition.description', [
                'quantity' => $stockLot->quantity,
                'name' => $stockLot->stockItem->name,
            ]);
            $data['icon'] = Icon::make('alert-circle');
            $data['color'] = '#A65F00';
            $data['bg-color'] = '#FEFCE8';
        }

        return $data;
    }
}
