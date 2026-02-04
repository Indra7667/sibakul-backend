<?php

namespace App\Policies\Blut;

use App\Models\Blut\BlutEvent;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BlutEventPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        $check = $user->privileges->where('id', '=', 16)->whereNotNull('pivot.can_read');

        return !empty($check->first());
        // return Response::deny('test');
    }

    /**
     * Determine whether the user can view the model.
     * @param User $user the user model
     * @param BlutEvent $blutEvent id of the event
     * @return Response allow or deny
     */
    public function view(User $user, BlutEvent $blutEvent): bool
    {
        return false;
        // return Response::deny('test');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, BlutEvent $blutEvent): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, BlutEvent $blutEvent): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, BlutEvent $blutEvent): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, BlutEvent $blutEvent): bool
    {
        return false;
    }
}
