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
            'Bandung',
            'Bandung Barat',
            'Cimahi',
            'Sumedang',
        ];

        foreach ($kotas as $name) {
            kota::create(['name' => $name]);
        }
    }
}
