<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $gender = rand(0,1);
        User::insert([
            'username' => Fake('id_ID')->name($gender?'male':'female'),
            'name' => Fake('id_ID')->name($gender?'male':'female'),
            'email' => Fake()->email(),
            'password' => Hash::make('@password123'),
        ]);
    }
}
