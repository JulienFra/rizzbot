<?php

namespace App\Policies;

use App\Models\MatchProfile;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/** Someone else's data does not exist for you: 404, not 403. */
class MatchProfilePolicy
{
    public function view(User $user, MatchProfile $profile): Response
    {
        return $profile->user_id === $user->id ? Response::allow() : Response::denyAsNotFound();
    }

    public function delete(User $user, MatchProfile $profile): Response
    {
        return $this->view($user, $profile);
    }
}
