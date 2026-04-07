<?php

namespace App\Models\Plut;

use App\Policies\Plut\EventSibakulPolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Plut\PlutEventSchedule;

#[usePolicy(EventSibakulPolicy::class)]
class PlutEventSibakul extends Model
{
    protected $table = "plut_event_sibakul"; // can't use implicit tablename since sibakul can't be plural

    protected $guarded = [];

    /**
     * Get the schedule that owns the PlutEventSibakul
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(PlutEventSchedule::class, 'schedule_id');
    }
}
