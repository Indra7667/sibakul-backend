<?php

namespace App\Models\masters;
use App\Models\masters\KemendagriCity;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KemendagriDistrict extends Model
{
    protected $fillable = [];

    /**
     * Get the province that owns the KemendagriDistrict
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(KemendagriCity::class, 'city_id');
    }
}
