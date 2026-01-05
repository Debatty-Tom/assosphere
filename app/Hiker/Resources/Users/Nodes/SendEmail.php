<?php

namespace App\Hiker\Resources\Users\Nodes;

use App\Mail\SendInvitation;
use App\Models\User;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;

class SendEmail extends Node implements Runnable
{
    use ValidatesRequests;
    use SendsPasswordResetEmails;

    public function execute(Trip $trip): void
    {
        $bag = $trip->baggage();
        if ($bag->hasAttribute('new_user_id')){
            $user = User::find($bag->new_user_id);

            $mail = new SendInvitation($user, Password::createToken($user));

            Mail::to($bag->email)->send($mail);
        }
    }
}
