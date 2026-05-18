<?php

namespace Database\Seeders;

use App\Models\kota;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KotaSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kotas = [
            'Kota Bandung',
            'Kab. Bandung Barat',
            'Kota Cimahi',
            'Kab. Sumedang',
        ];

        foreach ($kotas as $name) {
            kota::create(['name' => $name]);
        }
    }
}
