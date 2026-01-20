<?php

namespace App\Models\Privilege;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\MstAction;
use App\Models\Privilege\MstPrivilege;

class UserPrivilege extends Model
{
    use SoftDeletes;
    protected $with = ["action", "privilege"];

    protected $guarded = []; // uncomment for seeding
    // protected $fillable = []; // uncomment for production

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'from' => 'datetime',
            'until' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime'
        ];
    }

    /**
     * Get the action type of the UserPrivilege
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function action(): BelongsTo
    {
        return $this->belongsTo(MstAction::class, 'mst_action_id');
    }

    /**
     * Get the privilege that owns the UserPrivilege
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function privilege(): BelongsTo
    {
        return $this->belongsTo(MstPrivilege::class, 'mst_privilege_id');
    }
}
