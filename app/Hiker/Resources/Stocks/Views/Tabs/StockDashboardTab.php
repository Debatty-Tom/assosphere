<?php

namespace App\Hiker\Resources\Stocks\Views\Tabs;

use App\Models\StockAlert;
use App\Models\StockCategory;
use App\Models\StockLocation;
use App\Models\StockLot;
use App\Support\HasAlert;
use App\Support\HasNote;
use App\Support\HasOrganization;
use App\Support\HasTask;
use Hiker\Components\Card\Card;
use Hiker\Components\Header\Header;
use Hiker\Components\HStack\HStack;
use Hiker\Components\InnerTabs\InnerTab;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Text\Text;
use Hiker\Components\VStack\VStack;
use Hiker\Tracks\Trips\Trip;

class StockDashboardTab extends InnerTab
{
    use HasOrganization, HasNote, HasTask, HasAlert;

    public function __construct()
    {
        parent::__construct('stock');

        $this->label(__('views.stock.main.label'));
    }

    /**
     * Return the template's components
     */
    public function components(Trip $trip): array
    {
        return [
            Layout::make()
                ->fullwidth()
                ->main($this->main())
        ];
    }

    protected function main(): array
    {
        return [
            $this->getAlertCardSection(),
            $this->getStockLocationsCardSection(),
            $this->getSummaryCardsSection(),
        ];
    }

    protected function getAlertCardSection(): Card
    {
        return $this->cardSection(__('views.stock.main.alerts'), $this->getAlertCards());
    }

    protected function getAlertCards(): array
    {
        $cards = [];

        $stockAlerts = StockAlert::where('organization_id', $this->getCurrentOrganization()->id)->limit(3)->get();

        foreach ($stockAlerts as $alert) {
            $cards[] = $this->alertCard($alert);
        }

        return $cards;
    }

    protected function getStockLocationsCardSection(): Card
    {
        return $this->cardSection(__('views.stock.main.locations'), $this->getLocationCards());
    }

    protected function getLocationCards(): array
    {
        $cards = [];

        $stockLocations = StockLocation::where('organization_id', $this->getCurrentOrganization()->id)->limit(3)->get();

        foreach ($stockLocations as $stockLocation) {
            $cards[] = $this->locationCard($stockLocation);
        }

        return $cards;
    }

    protected function locationCard(StockLocation $stockLocation): Card
    {
        $quantity = 0;
        foreach ($stockLocation->stockLots as $stockLot) {
            $quantity += $stockLot->quantity;
        }

        return Card::make([
            VStack::make([
                HStack::make([
                    Text::make($stockLocation->name)->icon('map-pin'),
                    Text::make($quantity . ' items'),
                ]),
                Text::make($stockLocation->address ?? null)
            ])->css(['gap' => '20px']),
        ])->css(['width' => '100%', 'max-width' => '33%']);
    }

    protected function cardSection(string $title, array $cards): Card
    {
        return Card::make([
            Header::make()->title($title)->css(['margin-bottom' => '0']),
            HStack::make($cards)->justify('start'),
        ]);
    }

    protected function getSummaryCardsSection(): HStack
    {
        return HStack::make($this->getSummaryCards())->justify('start');
    }

    protected function getCardsInfos(): array
    {
        $cards = [];

        $itemsCount = 0;

        foreach (StockLot::where('organization_id', $this->getCurrentOrganization()->id)->get() as $stockLots) {
            $itemsCount += $stockLots->quantity;
        }

        if ($itemsCount > 0) {
            $cards[] = [
                'title' => $itemsCount,
                'description' => __('views.stock.main.cards.items')
            ];
        }

        $categoriesCount = StockCategory::where('organization_id', $this->getCurrentOrganization()->id)->count();

        if ($categoriesCount > 0) {
            $cards[] = [
                'title' => $categoriesCount,
                'description' => __('views.stock.main.cards.categories')
            ];
        }

        $locationsCount = StockLocation::where('organization_id', $this->getCurrentOrganization()->id)->count();

        if ($locationsCount > 0) {
            $cards[] = [
                'title' => $locationsCount,
                'description' => __('views.stock.main.cards.locations')
            ];
        }

        $alertCount = StockLocation::where('organization_id', $this->getCurrentOrganization()->id)->count();

        if ($alertCount > 0) {
            $cards[] = [
                'title' => $alertCount,
                'description' => __('views.stock.main.cards.alerts')
            ];
        }

        return $cards;
    }

    protected function getSummaryCards(): array
    {
        $summaryCards = [];

        foreach ($this->getCardsInfos() as $card) {
            $summaryCards[] = $this->summaryCard($card);
        }

        return $summaryCards;
    }

    protected function summaryCard(array $card): Card
    {
        return Card::make([
            HStack::make([
                VStack::make([
                    Text::make($card['title']),
                    Text::make($card['description'])->color('#B5B5B5')->modifier('small'),
                ])->css(['align-items' => 'center'])
            ])->justify('center')->align('center')
        ])->css(['width' => '100%']);
    }
}
