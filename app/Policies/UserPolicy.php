<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Can access admin dashboard
     */
    public function viewAdmin(User $authUser): bool
    {
        return $authUser->is_admin || $authUser->is_super_admin;
    }

    /**
     * Shared rule for sensitive user management actions
     */
    protected function canManageTarget(User $authUser, User $targetUser): bool
    {
        // Cannot manage yourself
        if ($authUser->id === $targetUser->id) {
            return false;
        }

        // Nobody can manage super admins
        if ($targetUser->is_super_admin) {
            return false;
        }

        return $authUser->is_super_admin;
    }

    public function manage(User $authUser, User $targetUser): bool
    {
        return $this->canManageTarget($authUser, $targetUser);
    }

    public function toggleRole(User $authUser, User $targetUser): bool
    {
        return $this->canManageTarget($authUser, $targetUser);
    }

    public function changePassword(User $authUser, User $targetUser): bool
    {
        if (! $targetUser) {
            return false;
        }

        // 1. Super Admin can do anything (including themselves)
        if ($authUser->is_super_admin) {
            return true;
        }

        // 2. Users can change their own password
        if ($authUser->id === $targetUser->id) {
            return true;
        }

        // 3. Admin can change NON-admin users only
        if ($authUser->is_admin) {
            return ! $targetUser->is_admin;
        }

        // 4. Everyone else: no access
        return false;
    }        

    public function delete(User $authUser, User $targetUser): bool
    {
        return $this->canManageTarget($authUser, $targetUser);
    }

    public function restore(User $authUser, User $targetUser): bool
    {
        return $this->canManageTarget($authUser, $targetUser);
    }
}