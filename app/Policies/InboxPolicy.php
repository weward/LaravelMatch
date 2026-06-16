<?php

namespace App\Policies;

use App\Concerns\UsesCustomPolicyResponses;
use App\Models\Inbox;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;

class InboxPolicy
{
    use UsesCustomPolicyResponses;

    public function viewAny(User $user)
    {
        return true;
    }

    public function view(User $user, Inbox $inbox)
    {
        return $inbox->isParticipant($user->id) ?: $this->toJsonResponse();
    }
}
