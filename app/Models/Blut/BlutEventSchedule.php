<?php

namespace App\Models\Blut;

use App\Policies\Blut\EventSchedulePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Blut\BlutEvent;
use Illuminate\Database\Eloquent\SoftDeletes;

#[UsePolicy(EventSchedulePolicy::class)]
class BlutEventSchedule extends Model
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
     * Get the event that owns the BlutEventSchedule
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(BlutEvent::class, 'blut_event_id');
    }
}
