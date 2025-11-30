<?php

namespace App;

use App\Hiker\Resources\Notes\Note;
use Hiker\Components\Card\Card;
use Hiker\Components\Card\Modifiers\CardPadding;
use Hiker\Components\Text\Text;
use Illuminate\Database\Eloquent\Model;

trait HasNote
{
    protected function getResourceNotes(Model $resource): array
    {
        $notesComponents = [];

        $resource->notes = $resource->notes ?? [];

        foreach ($resource->notes as $note) {
            $notesComponents[] = Card::make([
                Text::make($note->title),
            ])
                ->padding(CardPadding::Tight)
                ->read(app(Note::class)->setModel($note));
        }

        return $notesComponents ?? [];
    }
}
