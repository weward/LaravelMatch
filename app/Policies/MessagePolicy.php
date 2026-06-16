<?php

namespace App\Policies;

use App\Concerns\UsesCustomPolicyResponses;
use App\Models\Inbox;
use App\Models\User;

class MessagePolicy
{
    use UsesCustomPolicyResponses;

    public function store(User $user, Inbox $inbox)
    {
        return $inbox->isParticipant($user->id) ?: $this->toJsonResponse();
    }
}
