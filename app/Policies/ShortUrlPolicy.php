<?php

namespace App\Policies;

use App\Models\ShortUrl;
use App\Models\User;

class ShortUrlPolicy
{
    public function create(User $user): bool
    {
        return !$user->isSuperAdmin(); // Admin + Member only
    }
}
