<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MstAction extends Model
{
    use SoftDeletes;
    /*
    store available user action
    was meant for audit features, both logging, methods, and functions
    the basic is CRUD
    Create   => insert   any data and/or file to     database and user file directory
    Read     => read     any data and/or file from   database and user file directory
    Update   => update   any data and/or file from   database and user file directory
    Delete   => delete   any data and/or file from   database and user file directory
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
