<?php

namespace App\Policies;

use App\Models\User;
use App\Models\UserEmployment;
use Illuminate\Auth\Access\Response;

class UserEmploymentPolicy
{
    private $privilege = "data pegawai";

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
     * currently 4 feb 2026 doesn't need to read event id
     * add check to event id if needed
     * @param User $user the user model
     * @param int|UserEmployment $userEmployment id of the event or the event itself
     * @return bool is this action allowed
     */
    public function view(User $user, int|UserEmployment $userEmployment): bool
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
     * @param int|UserEmployment $userEmployment id of the event or the event itself
     * @return bool is this action allowed
     */
    public function update(User $user, int|UserEmployment $userEmployment): bool
    {
        $check = $user->hasPrivilege($this->privilege, canUpdate: true);
        // additional check for specific item here
        return $check;
    }

    /**
     * Determine whether the user can delete the model.
     * @param User $user the user model
     * @param int|UserEmployment $userEmployment id of the event or the event itself
     * @return bool is this action allowed
     */
    public function delete(User $user, int|UserEmployment $userEmployment): bool
    {
        $check = $user->hasPrivilege($this->privilege, canDelete: true);
        // additional check for specific item here
        return $check;
    }

    /**
     * Determine whether the user can restore the model.
     * @param User $user the user model
     * @param int|UserEmployment $userEmployment id of the event or the event itself
     * @return bool is this action allowed
     */
    public function restore(User $user, int|UserEmployment $userEmployment): bool
    {
        $check = $user->hasPrivilege($this->privilege, canUpdate: true);
        // additional check for specific item here
        return $check;
    }

    /**
     * Determine whether the user can permanently delete the model.
     * @param User $user the user model
     * @param int|UserEmployment $userEmployment id of the event or the event itself
     * @return bool is this action allowed
     */
    public function forceDelete(User $user, int|UserEmployment $userEmployment): bool
    {
        $check = $user->hasPrivilege($this->privilege, canDelete: true);
        // additional check for specific item here
        return $check;
    }
}
