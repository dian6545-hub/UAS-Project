<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaksi;
use App\Models\Pelanggan;
use Faker\Factory as Faker;

class TransaksiSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();
        $pelanggan = Pelanggan::all();

        foreach ($pelanggan as $customer) {
            for ($i = 0; $i < 3; $i++) {
                Transaksi::create([
                    'pelanggan_id' => $customer->id,
                    'tanggal_transaksi' => $faker->date(),
                    'jumlah_total' => $faker->randomFloat(2, 10, 100),
                    'metode_pembayaran' => $faker->randomElement(['Credit Card', 'Cash', 'Debit Card']),
                ]);
            }
        }
    }
}