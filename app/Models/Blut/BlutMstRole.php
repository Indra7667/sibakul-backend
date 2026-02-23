<?php

namespace App\Models\Blut;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\User;
use App\Policies\Blut\RolePolicy;

#[UsePolicy(RolePolicy::class)]
class BlutMstRole extends Model
{
    use SoftDeletes;
    /*
    store available blut roles
    */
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
     * The users that belong to the BlutMstRole
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
}
