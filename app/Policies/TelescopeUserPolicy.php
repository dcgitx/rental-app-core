<?php

namespace App\Policies;

use App\Models\TelescopeUser;
use App\Models\User;

class TelescopeUserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->is_admin ? true : false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, TelescopeUser $telescopeUser): bool
    {
        return $user->is_admin ? true : false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->is_admin ? true : false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, TelescopeUser $telescopeUser): bool
    {
        return $user->is_admin ? true : false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, TelescopeUser $telescopeUser): bool
    {
        return $user->is_admin ? true : false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, TelescopeUser $telescopeUser): bool
    {
        return $user->is_admin ? true : false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, TelescopeUser $telescopeUser): bool
    {
        return $user->is_admin ? true : false;
    }
}
