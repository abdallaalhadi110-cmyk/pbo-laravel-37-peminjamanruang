<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            BuildingSeeder::class,
            OrganizationSeeder::class,
            UserSeeder::class,
            FacilitySeeder::class,
            BorrowingSeeder::class,
        ]);
    }
}
