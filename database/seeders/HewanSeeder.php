<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hewan;
use Faker\Factory as Faker;

class HewanSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();
        for ($i = 0; $i < 20; $i++) {
            Hewan::create([
                'nama' => $faker->name(),
                'spesies' => $faker->randomElement(['Dog', 'Cat', 'Bird', 'Fish']),
                'jenis' => $faker->word(),
                'tanggal_lahir' => $faker->date(),
                'jenis_kelamin' => $faker->randomElement(['Male', 'Female']),
            ]);
        }
    }
}