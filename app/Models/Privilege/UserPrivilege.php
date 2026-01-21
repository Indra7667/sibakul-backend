<?php

namespace App\Models\Privilege;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use App\Models\MstAction;
use App\Models\Privilege\MstPrivilege;
use App\Models\Privilege\UserPrivilegeAction;


// pivot table to connect users and their privilege
/*
"
[a user could have one or more privilege].
on each of those privilege,
user could either create, view, update, and/or delete data related to said privilege
"
*/
class UserPrivilege extends Model
{
    use SoftDeletes;
    // protected $with = ["actions", "privilege"];

    protected $guarded = []; // uncomment for seeding
    // protected $fillable = []; // uncomment for production

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'from' => 'datetime',
            'until' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime'
        ];
    }

    /**
     * Get the action type of the UserPrivilege
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function actions(): BelongsToMany
    {
        return $this->belongsToMany( MstAction::class, UserPrivilegeAction::class);
    }

    /**
     * Get the privilege that owns the UserPrivilege
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function privilege(): BelongsTo
    {
        return $this->belongsTo(MstPrivilege::class, 'mst_privilege_id');
    }
}
