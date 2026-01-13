<?php

namespace App\Hiker\Resources\StockLots\Views;

use App\Hiker\Resources\ProjectEditions\ProjectEdition;
use App\Hiker\Resources\StockLots\StockLot;
use App\Models\StockAlert;
use App\Support\HasActions;
use App\Support\HasAlert;
use App\Support\HasProjectEdition;
use App\Support\LotStatus;
use Brick\Money\Money;
use Hiker\Components\Badge\Badge;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Card\Card;
use Hiker\Components\Card\Modifiers\CardPadding;
use Hiker\Components\Header\Header;
use Hiker\Components\HStack\HStack;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Section\Section;
use Hiker\Components\Text\Text;
use Hiker\Nodes\ResourceTemplate;
use Hiker\Tracks\Trips\Trip;

class SingleView extends ResourceTemplate
{
    use HasActions, HasProjectEdition, HasAlert;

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
        $lot = $trip->resource();

        return [
            Layout::make()
                ->fullwidth()
                ->sidebar()
                ->header($this->header($trip))
                ->main($this->main($trip, $lot))
                ->side($this->side($trip, $lot))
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

    protected function main(Trip $trip, StockLot $lot): array
    {
        return [
            $lot->stockAssignment ? $this->linkedResource($lot) : null,
            $this->getAlertCardSection($lot),
        ];
    }

    protected function linkedResource(StockLot $lot): Section
    {
        $projectEdition = $lot->stockAssignment->projectEdition;

        return Section::make(__('views.stock_lot.linked.edition'))
            ->components([
                Card::make([
                    Text::make(
                        $this->getProjectEditionName($projectEdition)
                    ),
                ])
                    ->padding(CardPadding::Tight)
                    ->read(app(ProjectEdition::class)->setModel($projectEdition))
            ]);
    }

    protected function getAlertCardSection(StockLot $lot): Section
    {
        return Section::make('')
            ->title(__('views.stock.main.alerts'))
            ->components($this->getAlertCards($lot));
    }

    protected function cardSection(string $title, array $cards): Card
    {
        return Card::make([
            Header::make()->title($title)->css(['margin-bottom' => '0']),
            HStack::make($cards)->justify('start'),
        ]);
    }

    protected function getAlertCards(StockLot $lot): array
    {
        $cards = [];

        foreach ($lot->stockAlerts as $alert) {
            $cards[] = $this->alertCard($alert);
        }

        return $cards;
    }

    protected function side(Trip $trip, StockLot $lot): array
    {
        return [
            $this->statusSection($trip, $lot),
            $this->dataSection($lot)
        ];
    }

    protected  function dataSection(StockLot $lot): Section
    {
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

        return Section::make(__('views.stock_lot.side.title'))
            ->components([
                $this->textComponent(__('views.stock_lot.side.quantity'), $lot->quantity),
                $this->textComponent(__('views.stock_lot.side.price.unit'), $price_unit),
                $this->textComponent(__('views.stock_lot.side.price.total'), $total),
                $lot->expiration_date
                    ? $this->textComponent(__('views.stock_lot.side.expiration'), $lot->expiration_date->format('d-m-Y'))
                    : null,
                $this->textComponent(__('views.stock_lot.side.location'), $lot->stockLocation->name ?? null),
            ]);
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
