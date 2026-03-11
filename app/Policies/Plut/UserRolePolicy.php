<?php

namespace App\Policies\Plut;

use App\Models\Plut\PlutUserRole;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserRolePolicy
{
    private $privilege = "Pembagian Tugas Plut";

    /**
     * Determine whether the user can view any models.
     * @param User $user the user model
     * @return bool is this action allowed
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPrivilege($this->privilege, canRead: true);
    }

    /**
     * Determine whether the user can view the model.
     * currently 4 feb 2026 doesn't need to read user role id
     * add check to user role id if needed
     * @param User $user the user model
     * @param int|PlutUserRole $plutUserRole id of the user role or the user role itself
     * @return bool is this action allowed
     */
    public function view(User $user, int|PlutUserRole $plutUserRole): bool
    {
        $check = $user->hasPrivilege($this->privilege, canRead: true);
        // additional check for specific item here
        return $check;
    }

    /**
     * Determine whether the user can create models.
     * @param User $user the user model
     * @return bool is this action allowed
     */
    public function create(User $user): bool
    {
        return $user->hasPrivilege($this->privilege, canCreate: true);
    }

    /**
     * Determine whether the user can update the model.
     * @param User $user the user model
     * @param int|PlutUserRole $plutUserRole id of the user role or the user role itself
     * @return bool is this action allowed
     */
    public function update(User $user, int|PlutUserRole $plutUserRole): bool
    {
        $check = $user->hasPrivilege($this->privilege, canUpdate: true);
        // additional check for specific item here
        return $check;
    }

    /**
     * Determine whether the user can delete the model.
     * @param User $user the user model
     * @param int|PlutUserRole $plutUserRole id of the user role or the user role itself
     * @return bool is this action allowed
     */
    public function delete(User $user, int|PlutUserRole $plutUserRole): bool
    {
        $check = $user->hasPrivilege($this->privilege, canDelete: true);
        // additional check for specific item here
        return $check;
    }
}
