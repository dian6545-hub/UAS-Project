<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan;
use Faker\Factory as Faker;

class PelangganSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();
        for ($i = 0; $i < 10; $i++) {
            Pelanggan::create([
                'nama' => $faker->name(),
                'email' => $faker->unique()->safeEmail(),
                'nomor_telepon' => $faker->phoneNumber(),
                'alamat' => $faker->address(),
            ]);
        }
    }
}