<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $bem = Organization::where('code', 'BEM-U')->first();
        $hmti = Organization::where('code', 'HMTI')->first();
        $robo = Organization::where('code', 'UKM-ROBO')->first();

        $users = [
            [
                'name' => 'Admin Sarpras Kampus',
                'email' => 'admin@kampus.ac.id',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '0811-0000-1001',
                'organization_id' => null,
            ],
            [
                'name' => 'Pengurus HMTI',
                'email' => 'hmti@kampus.ac.id',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone' => '0812-3456-7802',
                'organization_id' => $hmti?->id,
            ],
            [
                'name' => 'Sekretaris BEM-U',
                'email' => 'bem@kampus.ac.id',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone' => '0812-3456-7801',
                'organization_id' => $bem?->id,
            ],
            [
                'name' => 'Ketua UKM Robotika',
                'email' => 'robotika@kampus.ac.id',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone' => '0812-3456-7803',
                'organization_id' => $robo?->id,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['email' => $user['email']], $user);
        }
    }
}
