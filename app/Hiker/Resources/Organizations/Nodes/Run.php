<?php

namespace App\Hiker\Resources\Organizations\Nodes;

use Hiker\Nodes\Result;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;

class Run extends Node implements Runnable
{
    public function execute(Trip $trip): void
    {
        $bag = $trip->baggage();

        $organization = $bag->organization;

        $user = auth()->user();

        abort_unless(
            $user->organizations()->whereKey($organization['id'])->exists(),
            403
        );

        $user->update([
            'current_organization_id' => $organization['id'],
        ]);
    }
}
