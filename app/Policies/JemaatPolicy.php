<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Jemaat;
use Illuminate\Auth\Access\HandlesAuthorization;

class JemaatPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_jemaat');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Jemaat $jemaat): bool
    {
        return $user->can('view_jemaat');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create_jemaat');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Jemaat $jemaat): bool
    {
        return $user->can('update_jemaat');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Jemaat $jemaat): bool
    {
        return $user->can('delete_jemaat');
    }

    /**
     * Determine whether the user can bulk delete.
     */
    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_jemaat');
    }

    /**
     * Determine whether the user can permanently delete.
     */
    public function forceDelete(User $user, Jemaat $jemaat): bool
    {
        return $user->can('force_delete_jemaat');
    }

    /**
     * Determine whether the user can permanently bulk delete.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->can('force_delete_any_jemaat');
    }

    /**
     * Determine whether the user can restore.
     */
    public function restore(User $user, Jemaat $jemaat): bool
    {
        return $user->can('restore_jemaat');
    }

    /**
     * Determine whether the user can bulk restore.
     */
    public function restoreAny(User $user): bool
    {
        return $user->can('restore_any_jemaat');
    }

    /**
     * Determine whether the user can replicate.
     */
    public function replicate(User $user, Jemaat $jemaat): bool
    {
        return $user->can('replicate_jemaat');
    }

    /**
     * Determine whether the user can reorder.
     */
    public function reorder(User $user): bool
    {
        return $user->can('reorder_jemaat');
    }
}
