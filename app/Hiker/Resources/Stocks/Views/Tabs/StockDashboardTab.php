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
use App\Support\LotAvailability;
use Hiker\Components\Card\Card;
use Hiker\Components\Header\Header;
use Hiker\Components\HStack\HStack;
use Hiker\Components\InnerTabs\InnerTab;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Section\Section;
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

    protected function getAlertCardSection(): Section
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

    protected function getStockLocationsCardSection(): Section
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
        ])->css(['width' => '100%', 'max-width' => 'clamp(250px, 30%, 600px)'])
            ->read(app(\App\Hiker\Resources\StockLocations\StockLocation::class)->setModel($stockLocation));
    }

    protected function cardSection(string $title, array $cards): Section
    {
        $component = count($cards) === 0
            ? HStack::make([Text::make(__('utils.no_resource.alert')),])->justify('center')
            : HStack::make($cards)->justify('center')->css(['flex-wrap' => 'wrap', 'gap' => '10px']);

        return Section::make($title)
            ->components([$component]);
    }

    protected function getSummaryCardsSection(): Section
    {
        return $this->cardSection(
            __('views.stock.main.data'),
            $this->getCards()
        );
    }

    protected function getCards(): array
    {
        return [
            HStack::make($this->getSummaryCards())->justify('center')->css(['width' => '100%', 'flex-wrap' => 'wrap', 'gap' => '10px'])
        ];
    }

    protected function getCardsInfos(): array
    {
        $cards = [];

        $itemsCount = StockLot::where('organization_id', $this->getCurrentOrganization()->id)
            ->where('availability', '!=', LotAvailability::Sold)
            ->sum('quantity');

        $cards[] = [
            'title' => $itemsCount,
            'description' => __('views.stock.main.cards.items')
        ];

        $categoriesCount = StockCategory::where('organization_id', $this->getCurrentOrganization()->id)->count();

        $cards[] = [
            'title' => $categoriesCount,
            'description' => __('views.stock.main.cards.categories')
        ];

        $locationsCount = StockLocation::where('organization_id', $this->getCurrentOrganization()->id)->count();

        $cards[] = [
            'title' => $locationsCount,
            'description' => __('views.stock.main.cards.locations')
        ];

        $alertCount = StockAlert::where('organization_id', $this->getCurrentOrganization()->id)->count();

        $cards[] = [
            'title' => $alertCount,
            'description' => __('views.stock.main.cards.alerts')
        ];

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
        ])->css(['width' => '100%', 'max-width' => 'clamp(250px, 33%, 300px)', 'margin-left' => '0']);
    }
}
