<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $gdA = Building::where('code', 'GD-A')->firstOrFail();
        $gdTi = Building::where('code', 'GD-TI')->firstOrFail();
        $gdPkm = Building::where('code', 'GD-PKM')->firstOrFail();

        $facilities = [
            [
                'building_id' => $gdA->id,
                'code' => 'AUD-01',
                'name' => 'Auditorium Graha Utama',
                'facility_type' => 'auditorium',
                'capacity' => 300,
                'floor' => 1,
                'hourly_operational_cost' => 350000,
                'requires_tech_approval' => true,
                'status' => 'available',
                'description' => 'Auditorium utama berkapasitas besar untuk seminar nasional, wisuda mini, dan kuliah umum.',
                'specifications' => [
                    'has_stage_audio' => true,
                    'stage_area_sqm' => 64.0,
                    'microphone_count' => 8,
                    'projector_count' => 3,
                ],
            ],
            [
                'building_id' => $gdA->id,
                'code' => 'AUD-02',
                'name' => 'Ruang Seminar Cendekia',
                'facility_type' => 'auditorium',
                'capacity' => 120,
                'floor' => 3,
                'hourly_operational_cost' => 200000,
                'requires_tech_approval' => true,
                'status' => 'available',
                'description' => 'Ruang seminar berstandar konferensi dengan tata akustik modern.',
                'specifications' => [
                    'has_stage_audio' => true,
                    'stage_area_sqm' => 24.0,
                    'microphone_count' => 4,
                    'projector_count' => 2,
                ],
            ],
            [
                'building_id' => $gdPkm->id,
                'code' => 'AUD-03',
                'name' => 'Aula Kreativitas Mahasiswa',
                'facility_type' => 'auditorium',
                'capacity' => 150,
                'floor' => 2,
                'hourly_operational_cost' => 175000,
                'requires_tech_approval' => false,
                'status' => 'available',
                'description' => 'Aula serbaguna di PKM untuk rapat akbar organisasi, pentas seni, dan workshop.',
                'specifications' => [
                    'has_stage_audio' => true,
                    'stage_area_sqm' => 36.0,
                    'microphone_count' => 4,
                    'projector_count' => 1,
                ],
            ],
            [
                'building_id' => $gdTi->id,
                'code' => 'LAB-01',
                'name' => 'Lab Rekayasa Perangkat Lunak',
                'facility_type' => 'computer_lab',
                'capacity' => 40,
                'floor' => 2,
                'hourly_operational_cost' => 150000,
                'requires_tech_approval' => true,
                'status' => 'available',
                'description' => 'Laboratorium komputasi dengan 40 unit workstation spesifikasi pengembangan web dan mobile.',
                'specifications' => [
                    'pc_unit_count' => 40,
                    'os_stack' => 'Windows 11 Pro / Ubuntu 24.04 Dual-Boot',
                    'has_projector' => true,
                    'has_local_server' => true,
                    'installed_software' => ['PHP 8.3', 'Laravel Herd/XAMPP', 'VS Code', 'Git', 'Docker'],
                ],
            ],
            [
                'building_id' => $gdTi->id,
                'code' => 'LAB-02',
                'name' => 'Lab Jaringan & Keamanan Siber',
                'facility_type' => 'computer_lab',
                'capacity' => 35,
                'floor' => 3,
                'hourly_operational_cost' => 160000,
                'requires_tech_approval' => true,
                'status' => 'available',
                'description' => 'Laboratorium praktikum jaringan komputer dengan switch terkelola dan server lokal.',
                'specifications' => [
                    'pc_unit_count' => 35,
                    'os_stack' => 'Ubuntu Linux & Kali VM',
                    'has_projector' => true,
                    'has_local_server' => true,
                    'installed_software' => ['Wireshark', 'Packet Tracer', 'VirtualBox', 'Git'],
                ],
            ],
            [
                'building_id' => $gdTi->id,
                'code' => 'LAB-03',
                'name' => 'Lab Kecerdasan Buatan & IoT',
                'facility_type' => 'computer_lab',
                'capacity' => 30,
                'floor' => 4,
                'hourly_operational_cost' => 180000,
                'requires_tech_approval' => true,
                'status' => 'maintenance',
                'description' => 'Sedang dalam kalibrasi GPU workstation dan pembaruan jaringan internal.',
                'specifications' => [
                    'pc_unit_count' => 30,
                    'os_stack' => 'Ubuntu 24.04 + CUDA',
                    'has_projector' => true,
                    'has_local_server' => true,
                    'installed_software' => ['Python 3.12', 'PyTorch', 'Arduino IDE', 'ROS2'],
                ],
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(['code' => $facility['code']], $facility);
        }
    }
}
