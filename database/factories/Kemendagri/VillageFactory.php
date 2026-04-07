<?php

namespace Database\Factories\Kemendagri;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\masters\KemendagriDistrict;
use App\Models\masters\KemendagriVillage;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Masters\KemendagriVillage>
 */
class VillageFactory extends Factory
{
    /**
     * Define the model's default state.
     * id is char(10)
     * make sure districts aren't empty
     * make sure this is ran AFTER the village factory
     * @return array<string, mixed>
     */
    protected $model = KemendagriVillage::class; // related model

    public function definition(): array
    {
        $parent = KemendagriDistrict::select('id')->inRandomOrder()->first();
        $id = \sprintf("%02d", rand(1,99)); // zerofill 2 digits 01 ~ 99
        return [
            'id'            => $parent->id.$id,
            'district_id'   => $parent,
            'name'          => fake()->name()
        ];
    }
}
