<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use App\Policies\UserPrivilegePolicy;

#[UsePolicy(UserPrivilegePolicy::class)]
class UserPrivilege extends Pivot
{
    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = true;
}
