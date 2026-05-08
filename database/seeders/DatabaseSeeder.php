<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            BranchSeeder::class,
            VehicleSeeder::class,
            DriverSeeder::class,
            RouteSeeder::class,
            TripSeeder::class,
            AnnouncementSeeder::class,
        ]);
    }
}