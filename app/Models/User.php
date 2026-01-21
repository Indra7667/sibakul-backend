<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Laravel\Sanctum\HasApiTokens;

use App\Models\Privilege\UserPrivilege;
use App\Models\Privilege\MstPrivilege;
use App\Models\Privilege\UserRole;
use App\Models\Privilege\MstRole;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * eager load user's privilege, do note you still need to recheck user's privilege on incoming request
     * @var list<string>
     */
    // protected $with = ['privileges','roles']; // two-way pivot
    // protected $with = ['roles', 'userPrivileges']; // three-way pivot

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime'
        ];
    }

    /**
     * The privileges that belong to the User
     * use this if you don't need actions related to the privileges
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function privileges(): BelongsToMany
    {
        return $this->belongsToMany(MstPrivilege::class, UserPrivilege::class)
            ->withPivot('mst_action_id', 'since', 'until', 'created_at', 'updated_at');
    }

    /**
     * The roles that belong to the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(MstRole::class, UserRole::class)
            ->withPivot('since', 'until', 'created_at', 'updated_at');
    }

    /**
     * Get all of the userPrivileges for the User
     * use this if you need the list of posible action of each privileges
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function userPrivileges(): HasMany
    {
        return $this->hasMany(UserPrivilege::class);
    }

    /**
     * Get all of the userPrivileges for the User
     * use this if you need the list of posible action of each privileges
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function userRoles(): HasMany
    {
        return $this->hasMany(UserRole::class);
    }
}
