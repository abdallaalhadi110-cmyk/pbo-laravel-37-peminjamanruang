<?php

namespace Database\Seeders;

use App\Models\Building;
use Illuminate\Database\Seeder;

class BuildingSeeder extends Seeder
{
    public function run(): void
    {
        $buildings = [
            [
                'code' => 'GD-A',
                'name' => 'Gedung Rektorat & Graha Utama',
                'floor_count' => 4,
                'area_zone' => 'Kampus Pusat - Zona Utara',
                'description' => 'Gedung utama yang menaungi auditorium universitas, ruang seminar akademik, dan aula pimpinan.',
                'is_active' => true,
            ],
            [
                'code' => 'GD-TI',
                'name' => 'Gedung Teknik Informatika & Sains',
                'floor_count' => 5,
                'area_zone' => 'Kampus Teknik - Zona Timur',
                'description' => 'Pusat laboratorium komputer terpadu, riset jaringan, dan ruang seminar fakultas teknik.',
                'is_active' => true,
            ],
            [
                'code' => 'GD-PKM',
                'name' => 'Pusat Kegiatan Mahasiswa (PKM)',
                'floor_count' => 3,
                'area_zone' => 'Zona Kemahasiswaan - Zona Selatan',
                'description' => 'Fasilitas pendukung kegiatan organisasi kemahasiswaan, diskusi UKM, dan pelatihan komunitas.',
                'is_active' => true,
            ],
        ];

        foreach ($buildings as $building) {
            Building::updateOrCreate(['code' => $building['code']], $building);
        }
    }
}
