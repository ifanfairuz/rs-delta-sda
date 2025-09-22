<?php

namespace App\Policies;

use App\Models\Checkup;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CheckupPolicy
{
    public function before(User $user, string $ability): bool|null
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('checkup:view');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Checkup $checkup): bool
    {
        return $user->hasPermission('checkup:view') && (
            ($user->roles->firstWhere('code', 'dokter') !== null && $user->id === $checkup->doctor_id) ||
            ($user->roles->firstWhere('code', 'apoteker') !== null)
        );
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('checkup:create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Checkup $checkup): bool
    {
        return $user->hasPermission('checkup:update') && $checkup->recipe->status == Recipe::NOT_PROCESSED && (
            ($user->roles->firstWhere('code', 'dokter') !== null && $user->id === $checkup->doctor_id) ||
            ($user->roles->firstWhere('code', 'apoteker') !== null)
        );
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Checkup $checkup): bool
    {
        return $user->hasPermission('checkup:delete') && $checkup->recipe->status == Recipe::NOT_PROCESSED && (
            ($user->roles->firstWhere('code', 'dokter') !== null && $user->id === $checkup->doctor_id) ||
            ($user->roles->firstWhere('code', 'apoteker') !== null)
        );
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Checkup $checkup): bool
    {
        return $this->delete($user, $checkup);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Checkup $checkup): bool
    {
        return $this->delete($user, $checkup);
    }
}
