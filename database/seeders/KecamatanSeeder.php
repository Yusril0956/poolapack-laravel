<?php

namespace Database\Seeders;

use App\Models\kecamatan;
use App\Models\kota;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KecamatanSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kecamatanByKota = [
            'Bandung' => [
                'Andir',
                'Antapani',
                'Arcamanik',
                'Batununggal',
                'Bojongloa Kaler',
                'Bojongloa Kidul',
                'Buahbatu',
                'Cibeunying Kaler',
                'Cibeunying Kidul',
                'Cidadap',
            ],
            'Bandung Barat' => [
                'Cililin',
                'Cipeundeuy',
                'Cisarua',
                'Cikalong Wetan',
                'Cikalong Kulon',
                'Campaka',
                'Lembang',
            ],
            'Cimahi' => [
                'Cimahi Utara',
                'Cimahi Tengah',
                'Cimahi Selatan',
            ],
            'Sumedang' => [
                'Sumedang Selatan',
                'Sumedang Utara',
                'Cimalaka',
                'Jatinangor',
                'Tomo',
                'Darma',
            ],
        ];

        foreach ($kecamatanByKota as $kotaName => $names) {
            $kota = kota::where('name', $kotaName)->first();
            if (! $kota) {
                continue;
            }

            foreach ($names as $name) {
                kecamatan::create([
                    'name' => $name,
                    'kota_id' => $kota->id,
                ]);
            }
        }
    }
}
