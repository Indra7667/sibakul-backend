<?php

namespace App\Models\masters;
use App\Models\masters\KemendagriDistrict;
use Database\Factories\Kemendagri\VillageFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[UseFactory(VillageFactory::class)]
class KemendagriVillage extends Model
{
    use HasFactory;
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
