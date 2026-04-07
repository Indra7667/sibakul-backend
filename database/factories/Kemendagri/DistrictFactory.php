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
        $id = 0;

        while (empty($id) || $this->check($id)) {
            $id = $this->rollId($parent->id);
        }

        return [
            'id'        => $id,
            'city_id'   => $parent,
            'name'      => fake()->name()
        ];
    }

    private function rollId(int $parent): string
    {
        $district_id = \sprintf("%02d", rand(1, 99)); // zerofill 2 digits 01 ~ 99~
        $id = $parent . $district_id;
        return $id;
    }

    private function check($id): bool
    {
        $check = KemendagriDistrict::select('id')->where('id', '=', \intval($id))->first();
        return !empty($check->id); // return true if record exists
    }
}
