<?php

namespace App\Hiker\Resources\Stocks\Views\Tabs;

use App\AlertType;
use App\HasNote;
use App\HasOrganization;
use App\HasTask;
use App\Hiker\Resources\Notes\Note;
use App\Hiker\Resources\ProjectEditions\ProjectEdition;
use App\Hiker\Resources\Tasks\Task;
use App\Models\StockAlert;
use App\Models\StockAssignment;
use App\Models\StockCategory;
use App\Models\StockItem;
use App\Models\StockLocation;
use App\Models\StockLot;
use Carbon\Carbon;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Card\Card;
use Hiker\Components\Grid\Grid;
use Hiker\Components\Header\Header;
use Hiker\Components\HStack\HStack;
use Hiker\Components\Icon\Icon;
use Hiker\Components\Icon\Modifiers\IconSide;
use Hiker\Components\InnerTabs\InnerTab;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Section\Section;
use Hiker\Components\Tableview\ResourceTable;
use Hiker\Components\Text\Text;
use Hiker\Components\VStack\VStack;
use Hiker\Resource;
use Hiker\Tracks\Trips\Trip;
use Illuminate\Database\Eloquent\Model;

class StockDashboardTab extends InnerTab
{
    use HasOrganization, HasNote, HasTask;

    public function __construct()
    {
        parent::__construct('stock');

        $this->label('Dashboard');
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
        return $this->cardSection('Alerts and Notifications', $this->getAlertCards());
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

    protected function alertCard(StockAlert $alert): Card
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
        ])->css(['background-color' => $data['bg-color'], 'color' => $data['color'], 'width' => '100%', 'max-width' => '33%']);
    }

    protected function getAlertCardData(StockAlert $alert): array
    {
        $data = [];
        $itemCount = 0;

        $type = $alert->type;
        $stockLot = $alert->stockLot;
        $stockItem = $alert->stockItem;
        $projectEdition = $alert->projectEdition;

        if ($type === AlertType::Item->name) {
            foreach (StockLot::where('stock_item_id', $stockItem->id)->get() as $lot) {
                $itemCount += $lot->quantity;
            }

            $data['title'] = 'Low stock';
            $data['description'] = 'There is only ' . $itemCount . ' ' . $stockItem->name;
            $data['icon'] = Icon::make('box');
            $data['color'] = '#1447E6';
            $data['bg-color'] = '#BEDBFF';
        } elseif ($type === AlertType::Expiration->name) {
            $data['title'] = 'Nearly expired items';
            $data['description'] = $stockLot->quantity . ' of ' . $stockLot->stockItem->stockCategory->name . ' expire in ' . Carbon::parse($stockLot->expiration_date)->diffForHumans();
            $data['icon'] = Icon::make("alert-circle");
            $data['color'] = '#C10007';
            $data['bg-color'] = '#F54900';
        } elseif ($type === AlertType::ProjectEdition->name) {
            $data['title'] = 'Missing items';
            $data['description'] = 'There is still ' . $stockLot->quantity . ' ' . $stockLot->stockItem->name . ' to buy for the project: ' . $projectEdition->project->name;
            $data['icon'] = Icon::make('alert-circle');
            $data['color'] = '#A65F00';
            $data['bg-color'] = '#FEFCE8';
        }

        return $data;
    }

    protected function getStockLocationsCardSection(): Card
    {
        return $this->cardSection('Stock locations', $this->getLocationCards());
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
                'description' => 'Total items'
            ];
        }

        $categoriesCount = StockCategory::where('organization_id', $this->getCurrentOrganization()->id)->count();

        if ($categoriesCount > 0) {
            $cards[] = [
                'title' => $categoriesCount,
                'description' => 'Categories'
            ];
        }

        $locationsCount = StockLocation::where('organization_id', $this->getCurrentOrganization()->id)->count();

        if ($locationsCount > 0) {
            $cards[] = [
                'title' => $locationsCount,
                'description' => 'Locations'
            ];
        }

        $alertCount = StockLocation::where('organization_id', $this->getCurrentOrganization()->id)->count();

        if ($alertCount > 0) {
            $cards[] = [
                'title' => $alertCount,
                'description' => 'Alerts'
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
