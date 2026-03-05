<?php

namespace App\Models\Masters;
use App\Models\masters\KemendagriCity;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KemendagriProvince extends Model
{
    protected $fillable = [];

    /**
     * Get all of the cities for the KemendagriProvince
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function cities(): HasMany
    {
        return $this->hasMany(KemendagriCity::class, 'province_id');
    }
}
