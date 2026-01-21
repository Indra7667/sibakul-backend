<?php

namespace App\Models\Privilege;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use App\Models\Privilege\UserPrivilege;
use App\Models\Privilege\MstRole;
use Illuminate\Database\Eloquent\SoftDeletes;

class MstPrivilege extends Model
{
    use SoftDeletes;
    // protected $with = ['role'];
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
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime'
        ];
    }

    /**
     * Get all of the user for the Privilege
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function user(): BelongsToMany
    {
        return $this->belongsToMany(User::class, UserPrivilege::class);
    }

    /**
     * Get the role that owns the MstPrivilege
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(MstRole::class, 'mst_role_id');
    }
}
