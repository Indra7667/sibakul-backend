<?php

namespace App\Models\masters;
use App\Models\masters\KemendagriProvince;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KemendagriCity extends Model
{
    protected $fillable = [];

    /**
     * Get the province that owns the KemendagriCity
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function province(): BelongsTo
    {
        return $this->belongsTo(KemendagriProvince::class, 'province_id');
    }
}
