<?php

namespace App\Models\masters;
use App\Models\masters\KemendagriCity;
use Database\Factories\Kemendagri\DistrictFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[UseFactory(DistrictFactory::class)]
class KemendagriDistrict extends Model
{
    use HasFactory;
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
