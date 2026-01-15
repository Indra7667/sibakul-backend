<?php

namespace App\Models\Privilege;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Privilege\MstPrivilege;
use Illuminate\Database\Eloquent\SoftDeletes;

class MstRole extends Model
{
    use SoftDeletes;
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
     * Get all of the privileges for the MstRole
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function privileges(): HasMany
    {
        return $this->hasMany(MstPrivilege::class);
    }
}
