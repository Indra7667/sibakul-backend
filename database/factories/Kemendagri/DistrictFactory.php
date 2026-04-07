<?php

namespace Database\Factories\Kemendagri;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\masters\KemendagriCity;
use App\Models\masters\KemendagriDistrict;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Masters\KemendagriDistrict>
 */
class DistrictFactory extends Factory
{
    /**
     * Define the model's default state.
     * id is char(6)
     * make sure cities aren't empty
     * make sure this is ran BEFORE the village factory
     * @return array<string, mixed>
     */
    protected $model = KemendagriDistrict::class; // related model

    public function definition(): array
    {
        $parent = KemendagriCity::select('id')->inRandomOrder()->first();
        $id = \sprintf("%02d", rand(1,99)); // zerofill 2 digits 01 ~ 99
        return [
            'id'        => $parent->id.$id,
            'city_id'   => $parent,
            'name'      => fake()->name()
        ];
    }
}
