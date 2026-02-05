<?php

namespace App\Models\Blut;

use Illuminate\Database\Eloquent\Model;
use App\Policies\Blut\ServicePolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;

#[UsePolicy(ServicePolicy::class)]
class BlutService extends Model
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
