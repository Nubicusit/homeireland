<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Property;
use App\Models\User;

class PropertyPolicy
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

    public function view(?User $user, Property $property): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('agent', 'pseller', 'admin');
    }

    public function update(User $user, Property $property): bool
    {
        return (int) $user->id === (int) $property->user_id;
    }

    public function delete(User $user, Property $property): bool
    {
        return (int) $user->id === (int) $property->user_id;
    }
}

