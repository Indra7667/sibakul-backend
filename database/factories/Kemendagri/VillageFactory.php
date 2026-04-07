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
        $id = 0;

        while (empty($id) || $this->check($id)) {
            $id = $this->rollId($parent->id);
        }
        return [
            'id'            => $id,
            'district_id'   => $parent,
            'name'          => fake()->name()
        ];
    }

    private function rollId(int $parent): string
    {
        $village_id = \sprintf("%04d", rand(1, 9999)); // zerofill 4 digits 0001 ~ 9999~
        $id = $parent . $village_id;
        return $id;
    }

    private function check($id): bool
    {
        $check = KemendagriVillage::select('id')->where('id', '=', \intval($id))->first();
        return !empty($check->id); // return true if record exists
    }
}
