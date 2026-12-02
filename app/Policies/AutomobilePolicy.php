<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Automobiles;
use App\Models\User;

class AutomobilePolicy
{
    /**
     * Intercept all checks: Admins can do anything.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Automobiles $automobile): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('agent', 'pseller', 'admin');
    }

    public function update(User $user, Automobiles $automobile): bool
    {
        return (int) $user->id === (int) $automobile->user_id;
    }

    public function delete(User $user, Automobiles $automobile): bool
    {
        return (int) $user->id === (int) $automobile->user_id;
    }
}

