<?php

namespace App\Hiker\Chrome;

use App\Models\Organization;
use Hiker\Components\Badge\Badge;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Dashboard\DashboardConstructor;
use Hiker\Components\DataList\DataList;
use Hiker\Components\Dropdown\Section;
use Hiker\Components\Header\Header;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Card\Card;
use Hiker\Components\Text\Text;
use Hiker\Components\Article\Article;
use Hiker\Components\Article\ArticleSize;

class Dashboard extends DashboardConstructor
{
    protected function components():array{
        return [
            Layout::make([
                Header::make()
                    ->title('hey')
                    ->badges([
                        Badge::make()
                            ->label('Some tag')
                            ->modifiers(['purple', 'pill']),
                    ])
                    ->actions([
                        Btn::make()
                            ->label('Print')
                            ->icon('printer'),
                        Btn::make()
                            ->icon('pencil')
                    ]),
                DataList::make()
                    ->title('Organizations')
                    ->row('Bio', 'test')
                    ->row('URL', 'test')
                    ->row('Phone', 'test'),
            ])
        ];
    }
}
