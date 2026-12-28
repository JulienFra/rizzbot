<?php

namespace App\Policies;

use App\Models\TrainingAttempt;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/** Someone else's data does not exist for you: 404, not 403. */
class TrainingAttemptPolicy
{
    public function view(User $user, TrainingAttempt $attempt): Response
    {
        return $attempt->user_id === $user->id ? Response::allow() : Response::denyAsNotFound();
    }
}
