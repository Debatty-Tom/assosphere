<?php

namespace App\Hiker\Resources\StockLots\Views;

use App\Hiker\Resources\StockLots\StockLot;
use App\Support\HasActions;
use App\Support\LotStatus;
use Brick\Money\Money;
use Hiker\Components\Badge\Badge;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Header\Header;
use Hiker\Components\HStack\HStack;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Section\Section;
use Hiker\Components\Text\Text;
use Hiker\Nodes\ResourceTemplate;
use Hiker\Tracks\Trips\Trip;

class SingleView extends ResourceTemplate
{
    use HasActions;

    /**
     * Return the tab label
     */
    public function label(): string
    {
        return $this->resource->stockItem->name ?? 'test';
    }

    /**
     * Return the template's components
     */
    public function components(Trip $trip): array
    {
        return [
            Layout::make()
                ->fullwidth()
                ->sidebar()
                ->header($this->header($trip))
                ->main($this->main($trip))
                ->side($this->side($trip))
        ];
    }

    protected function header(Trip $trip): array
    {
        return [
            Header::make()
                ->title($this->label())
                ->actions($this->getActions($trip)),
        ];
    }

    protected function main(Trip $trip): array
    {
        return [
            Section::make('Linked resource')
                ->components([

                ])
        ];
    }

    protected function side(Trip $trip): array
    {
        $lot = $trip->resource();
        $total = null;
        $price_unit = null;

        if ($lot->price_amount) {
            $money = Money::ofMinor(
                $lot->price_amount,
                $lot->price_currency
            );

            $total = $money->multipliedBy($lot->quantity)->formatTo('fr_FR');
            $price_unit = $money->formatTo('fr_FR');
        }

        return [
            $this->statusSection($trip, $lot),
            Section::make(__('views.stock_lot.side.title'))
                ->components([
                    $this->textComponent(__('views.stock_lot.side.quantity'), $lot->quantity),
                    $this->textComponent(__('views.stock_lot.side.price.unit'), $price_unit),
                    $this->textComponent(__('views.stock_lot.side.price.total'), $total),
                ])
        ];
    }

    protected function textComponent(string $title, $SecondItem, bool $isString = true)
    {
        return HStack::make([
            Text::make($title),
            $isString
                ? Text::make($SecondItem)
                : $SecondItem,
        ])->align('center');
    }

    protected function statusSection(Trip $trip, StockLot $lot): Section
    {
        return Section::make(__('views.stock_lot.side.status.title'))
                ->components([
                    Badge::make()
                        ->label($lot->status->getTranslatedStatus())
                        ->modifiers([$lot->status->getColor(), 'pill']),
                    $this->buyLot($lot, $trip),
                ]);
    }

    protected function buyLot(StockLot $lot, Trip $trip): Btn|null
    {
        return $lot->status === LotStatus::ToBuy
            ? Btn::make()->label(__('views.stock_lot.side.status.button'))->flow($trip->resource(), 'buy')
            : null;
    }
}
