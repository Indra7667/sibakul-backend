<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

use Carbon\Carbon;

use App\Models\Privilege\UserPrivilege;
use App\Models\Privilege\MstPrivilege;
use App\Models\UserEmployment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use App\Policies\UserPolicy;

#[UsePolicy(UserPolicy::class)]
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * eager load user's privilege, do note you still need to recheck user's privilege on incoming request
     * @var list<string>
     */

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
            // 'pegawai_since' => 'datetime',
            // 'pegawai_until' => 'datetime',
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
            ->withPivot('can_create', 'can_read', 'can_update', 'can_delete', 'since', 'until', 'created_at', 'updated_at')
            ->wherePivot('until', '>=', Carbon::now()->format('Y-m-d H:i:s'))
            ->orWherePivotNull('until');
    }

    public static function hasPrivilege(
        int|string $privilege,
        ?bool $canCreate = false,
        ?bool $canRead = false,
        ?bool $canUpdate = false,
        ?bool $canDelete = false,
    ): bool {
        $allow = false;
        $priv = Auth::user()->privileges;

        $priv = \gettype($privilege) == 'string' ?
            $priv->where('name', $privilege) :
            $priv->where('id', $privilege);

        if ($canCreate) {
            $priv = $priv->whereNotNull('pivot.can_create');
        }
        if ($canRead) {
            $priv = $priv->whereNotNull('pivot.can_read');
        }
        if ($canUpdate) {
            $priv = $priv->whereNotNull('pivot.can_update');
        }
        if ($canDelete) {
            $priv = $priv->whereNotNull('pivot.can_delete');
        }

        $allow = !empty($priv->first());
        return $allow;
    }

    /**
     * Get all of the employment for the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function employments(): HasMany
    {
        return $this->hasMany(UserEmployment::class);
    }

    // /**
    //  * Get all of the userPrivileges for the User
    //  * use this if you need the list of posible action of each privileges
    //  * @return \Illuminate\Database\Eloquent\Relations\HasMany
    //  */
    // public function userPrivileges(): HasMany
    // {
    //     return $this->hasMany(UserPrivilege::class);
    // }
}
