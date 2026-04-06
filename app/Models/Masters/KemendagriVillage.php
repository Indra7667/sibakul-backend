<?php

namespace App\Models\masters;
use App\Models\masters\KemendagriDistrict;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KemendagriVillage extends Model
{
    protected $fillable = [];

    /**
     * Get the province that owns the KemendagriVillage
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function province(): BelongsTo
    {
        return $this->belongsTo(KemendagriDistrict::class, 'district_id');
    }
}
