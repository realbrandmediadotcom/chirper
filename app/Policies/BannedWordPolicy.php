<?php

namespace App\Policies;

use App\Models\BannedWord;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BannedWordPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, BannedWord $bannedWord): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $authUser): bool
    {
        return $authUser->is_admin || $authUser->is_super_admin;
    }

    /**
     * Determine whether the user can update and/or edit the model.
     */
    public function update(User $authUser, BannedWord $word): bool
    {
        return $authUser->is_admin || $authUser->is_super_admin;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $authUser, BannedWord $word): bool
    {
        return $authUser->is_admin || $authUser->is_super_admin;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, BannedWord $bannedWord): bool
    {
        return $user->is_super_admin;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, BannedWord $bannedWord): bool
    {
        return $user->is_super_admin;
    }
}
