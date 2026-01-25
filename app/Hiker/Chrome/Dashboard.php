<?php

namespace App\Hiker\Chrome;

use App\Models\Organization;
use App\Models\ProjectEdition;
use App\Models\StockAlert;
use App\Models\StockLocation;
use App\Models\StockLot;
use App\Models\Task;
use App\Models\User;
use App\Support\AlertType;
use App\Support\HasOrganization;
use App\Support\HasProjectEdition;
use App\Support\HasTextComponent;
use App\Support\LotAvailability;
use App\Support\TaskStatus;
use Hiker\Components\Badge\Badge;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Card\Card;
use Hiker\Components\Card\Modifiers\CardPadding;
use Hiker\Components\Dashboard\DashboardConstructor;
use Hiker\Components\Header\Header;
use Hiker\Components\HStack\HStack;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Section\Section;
use Hiker\Components\Text\Text;
use Hiker\Components\VStack\VStack;

class Dashboard extends DashboardConstructor
{
    use HasOrganization, HasTextComponent, HasProjectEdition;

    protected function components(): array
    {
        $organization = $this->getCurrentOrganization();
        $user = auth()->user();

        $data = $this->decideWhatToShow($organization, $user);

        return [
            Layout::make()
                ->fullwidth()
                ->sideBar()
                ->header($this->header($organization, $user))
                ->main($this->main(
                    $data['nextEdition'],
                    $data['expirationAlerts']
                ))
                ->side($this->side(
                    $data['userTasks'],
                    $organization
                )),
        ];
    }


    protected function decideWhatToShow(Organization $organization, User $user): array
    {
        $nextEdition = ProjectEdition::query()
            ->whereHas('project', fn($q) => $q->where('organization_id', $organization->id)
            )
            ->whereDate('start_date', '>=', now())
            ->orderBy('start_date')
            ->first();

        $userTasks = Task::query()
            ->where('organization_id', $organization->id)
            ->where('status', TaskStatus::Pending)
            ->whereHas('assignments', fn($q) => $q->where('user_id', $user->id)
            )
            ->orderBy('date')
            ->take(3)
            ->get();

        $expirationAlerts = StockAlert::query()
            ->where('organization_id', $organization->id)
            ->where('type', AlertType::Expiration->value)
            ->latest()
            ->take(3)
            ->get();

        return [
            'nextEdition' => $nextEdition,
            'userTasks' => $userTasks,
            'expirationAlerts' => $expirationAlerts,
        ];
    }

    protected function header(Organization $organization, User $user): array
    {
        return [
            Header::make('')
                ->title(__('views.dashboard.welcome', ['name' => $user->name]))
                ->badges([
                    Badge::make()
                        ->label($organization->name)
                        ->modifiers(['purple', 'pill']),
                ])
                ->extras([
                    Text::make($organization->description),
                ])
        ];
    }

    protected function main(
        ?ProjectEdition $nextEdition,
                        $expirationAlerts
    ): array
    {
        if ($nextEdition === null) {
            return [
                $this->emptyEditionSection(),
                $this->getSummaryCardsSection(),
            ];
        }

        $editionName = $this->getProjectEditionName($nextEdition);

        return [
            Section::make('')
                ->title(__('views.dashboard.edition'))
                ->components([
                    Card::make([
                        Text::make($editionName),
                    ])->read(
                        app(\App\Hiker\Resources\ProjectEditions\ProjectEdition::class)
                            ->setModel($nextEdition)
                    ),
                ]),
            $this->getSummaryCardsSection(),
        ];
    }

    protected function emptyEditionSection(): Section
    {
        return Section::make('')
            ->title(__('views.dashboard.edition'))
            ->components([
                HStack::make([
                    Text::make(__('views.dashboard.no_edition')),
                ])->justify('center'),
            ]);
    }


    protected function side($userTasks, Organization $organization): array
    {
        return [
            Section::make(__('views.dashboard.side.title'))
                ->components($this->getOrganizationData($organization)),
            Section::make(__('views.project_editions.main.tasks'))
                ->components($this->getUserTasks($userTasks))
                ->button(
                    Btn::make()->draft(new \App\Hiker\Resources\Tasks\Task)->label(__('utils.buttons.new'))
                ),
        ];
    }

    protected function getOrganizationData(Organization $organization): array
    {
        $firstUser = $organization->users()
            ->orderBy('created_at')
            ->first();

        return [
            $this->textComponent(
                __('views.dashboard.side.created_at'),
                optional($organization->created_at)?->diffForHumans() ?? __('—')
            ),

            $this->textComponent(
                __('views.dashboard.side.created_by'),
                $firstUser?->name ?? __('—')
            ),

            $this->textComponent(
                __('views.dashboard.side.members'),
                $organization->users()->count() ?? 0
            ),

            $this->textComponent(
                __('views.dashboard.side.projects'),
                $organization->projects()->count() ?? 0
            ),

            $this->textComponent(
                __('views.dashboard.side.tasks'),
                $organization->tasks()
                    ->where('status', TaskStatus::Pending)
                    ->count() ?? 0
            ),
        ];
    }


    protected function getUserTasks($userTasks): array
    {
        $cards = [];

        if (count($userTasks) === 0) {
            return [
                HStack::make([
                    Text::make(__('views.dashboard.no_task')),
                ])->justify('center'),
            ];
        }

        foreach ($userTasks as $userTask) {
            $cards[] = Card::make([
                Text::make($userTask->title),
            ])
                ->padding(CardPadding::Tight)
                ->read(app(\App\Hiker\Resources\Tasks\Task::class)->setModel($userTask));
        }

        return $cards;
    }

    protected function getSummaryCardsSection(): Section
    {
        return Section::make('')
            ->title('Quelques informations')
            ->components([
                HStack::make($this->getSummaryCards())->justify('center')->css(['flex-wrap' => 'wrap', 'gap' => '10px']),
            ]);
    }

    protected function getCardsInfos(): array
    {
        $cards = [];

        $itemsCount = 0;

        foreach (StockLot::where('organization_id', $this->getCurrentOrganization()->id)->where('availability', LotAvailability::Available->value)->get() as $stockLots) {
            $itemsCount += $stockLots->quantity;
        }

        $cards[] = [
            'title' => $itemsCount,
            'description' => __('views.dashboard.cards.items')
        ];

        $cards[] = [
            'title' => StockAlert::where('organization_id', $this->getCurrentOrganization()->id)->count(),
            'description' => __('views.stock.main.cards.alerts')
        ];

        $cards[] = [
            'title' => StockLocation::where('organization_id', $this->getCurrentOrganization()->id)->count(),
            'description' => __('views.stock.main.cards.locations')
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
        ])->css(['width' => '100%', 'max-width' => '275px', 'margin-left' => '0']);
    }
}
