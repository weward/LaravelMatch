<?php

namespace App\Policies;

use App\Concerns\UsesCustomPolicyResponses;
use App\Models\User;

class ProfilePolicy
{
    use UsesCustomPolicyResponses;

    public function viewAny()
    {
        return true;
    }

    public function view(User $user)
    {
        return true;
    }

    public function sendMessage(User $user, User $recipient)
    {
        // Prevent sending to self
        return $user->id != $recipient->id ?: $this->toJsonResponse();
    }
}
