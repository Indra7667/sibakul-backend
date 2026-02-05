<?php

namespace App\Models\Blut;

use Illuminate\Database\Eloquent\Model;
use App\Policies\Blut\ServicePolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;

#[UsePolicy(ServicePolicy::class)]
class BlutService extends Model
{
    //
}
