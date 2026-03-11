<?php

namespace App\Models\Plut;

use App\Policies\Plut\EventSchedulePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Plut\PlutEvent;
use Illuminate\Database\Eloquent\SoftDeletes;

#[UsePolicy(EventSchedulePolicy::class)]
class PlutEventSchedule extends Model
{
    use SoftDeletes;
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime'
        ];
    }

    /**
     * Get the event that owns the PlutEventSchedule
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(PlutEvent::class, 'plut_event_id');
    }
}
