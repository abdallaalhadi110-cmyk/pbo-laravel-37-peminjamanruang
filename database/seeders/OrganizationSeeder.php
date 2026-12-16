<?php

namespace Database\Seeders;

use App\Models\Organization;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    public function run(): void
    {
        $organizations = [
            [
                'code' => 'BEM-U',
                'name' => 'Badan Eksekutif Mahasiswa Universitas',
                'category' => 'BEM',
                'advisor_name' => 'Dr. Hendra Wijaya, M.T.',
                'contact_email' => 'bem@kampus.ac.id',
                'contact_phone' => '0812-3456-7801',
                'is_verified' => true,
            ],
            [
                'code' => 'HMTI',
                'name' => 'Himpunan Mahasiswa Teknik Informatika',
                'category' => 'Himpunan',
                'advisor_name' => 'Rina Kusuma, S.Kom., M.Cs.',
                'contact_email' => 'hmti@kampus.ac.id',
                'contact_phone' => '0812-3456-7802',
                'is_verified' => true,
            ],
            [
                'code' => 'UKM-ROBO',
                'name' => 'UKM Robotika & Riset Teknologi',
                'category' => 'UKM',
                'advisor_name' => 'Ir. Bambang Pratama, M.Eng.',
                'contact_email' => 'robotika@kampus.ac.id',
                'contact_phone' => '0812-3456-7803',
                'is_verified' => true,
            ],
            [
                'code' => 'UKM-SENI',
                'name' => 'UKM Teater & Paduan Suara Kampus',
                'category' => 'UKM',
                'advisor_name' => 'Dra. Ratna Sari, M.Hum.',
                'contact_email' => 'seni@kampus.ac.id',
                'contact_phone' => '0812-3456-7804',
                'is_verified' => true,
            ],
        ];

        foreach ($organizations as $organization) {
            Organization::updateOrCreate(['code' => $organization['code']], $organization);
        }
    }
}
