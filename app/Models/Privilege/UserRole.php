<?php

namespace App\Models\Privilege;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Privilege\UserPrivilege;
use App\Models\Privilege\MstRole;

class UserRole extends Model
{
    use SoftDeletes;
    protected $with = ['role'];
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
     * Get the role that owns the UserRole
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(MstRole::class, 'mst_role_id');
    }

    /**
     * Get all of the userPrivilege for the UserRole
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function userPrivilege(): HasMany
    {
        return $this->hasMany(UserPrivilege::class, 'user_role_id');
    }
}
