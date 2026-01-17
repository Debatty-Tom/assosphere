<?php

namespace App\Support;

use App\Hiker\Resources\Notes\Note;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Btn\Modifiers\BtnSize;
use Hiker\Components\Card\Card;
use Hiker\Components\Card\Modifiers\CardPadding;
use Hiker\Components\HStack\HStack;
use Hiker\Components\Text\Text;
use Illuminate\Database\Eloquent\Model;

trait HasNote
{
    protected function getResourceNotes(Model $resource): array
    {
        $notesComponents = [];

        $notes = $resource->notes ?? [];

        if (count($notes) === 0) {
            return [
                HStack::make([
                    Text::make(__('utils.no_resource.note')),
                ])->justify('center'),
            ];
        }

        $index = 0;
        $shouldDisplaySeeMore = false;

        foreach ($notes as $note) {
            $index++;

            if ($index > 3) {
                $shouldDisplaySeeMore = true;
                continue;
            }

            $notesComponents[] = Card::make([
                Text::make($note->title),
            ])
                ->padding(CardPadding::Tight)
                ->read(app(Note::class)->setModel($note));
        }

        if ($shouldDisplaySeeMore) {
            $notesComponents[] = HStack::make([
                Btn::make()
                    ->size(BtnSize::Regular)
                    ->label(__('utils.buttons.see_all'))
            ])->justify('center')->align('center');
        }

        return $notesComponents ?? [];
    }
}
