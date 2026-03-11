<?php

namespace App\Models\Plut;

use Illuminate\Database\Eloquent\Model;
use App\Policies\Plut\ServicePolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;

#[UsePolicy(ServicePolicy::class)]
class PlutService extends Model
{
        protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime'
        ];
    }
}
