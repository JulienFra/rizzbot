<?php

namespace App\Policies;

use App\Models\Opener;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class OpenerPolicy
{
    public function update(User $user, Opener $opener): Response
    {
        return $opener->matchProfile->user_id === $user->id ? Response::allow() : Response::denyAsNotFound();
    }
}
