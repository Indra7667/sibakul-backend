<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MstTag extends Model
{
    use SoftDeletes;
    /*
    store available tags
    was meant for any type of listings, be it product, events, people
    */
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
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime'
        ];
    }
}
