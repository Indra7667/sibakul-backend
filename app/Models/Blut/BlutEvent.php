<?php

namespace App\Models\Blut;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Blut\BlutService;
use App\Models\Blut\BlutEventSchedule;
use App\Policies\Blut\BlutEventPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;

#[UsePolicy(BlutEventPolicy::class)]
class BlutEvent extends Model
{

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'pegawai_since' => 'datetime',
            'pegawai_until' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime'
        ];
    }

    /**
     * Get the service associated with the Event
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(BlutService::class,'blut_service_id');
    }

    /**
     * Get all of the schedules for the BlutEvent
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(BlutEventSchedule::class);
    }
}
