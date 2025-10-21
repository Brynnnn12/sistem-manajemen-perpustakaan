<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Denda;

class DendaPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('Admin');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Denda $denda): bool
    {
        return $user->hasRole('Admin') ||
            ($user->id === $denda->member->user_id);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('Admin');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Denda $denda): bool
    {
        return $user->hasRole('Admin');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Denda $denda): bool
    {
        return $user->hasRole('Admin');
    }
}
