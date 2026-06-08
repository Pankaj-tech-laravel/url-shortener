<?php

namespace App\Policies;

use App\Models\User;

class InvitationPolicy
{
    public function invite(User $user): bool
    {
        return in_array($user->role, ['SuperAdmin', 'Admin']);
    }
}