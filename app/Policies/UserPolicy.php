<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /** Admins manage every account but their own, so they cannot lock themselves out. */
    public function manage(User $actor, User $account): bool
    {
        return $actor->isAdmin() && ! $actor->is($account);
    }
}
