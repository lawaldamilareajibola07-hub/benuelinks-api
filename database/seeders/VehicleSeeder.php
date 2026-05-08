<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        $branches = Branch::all();

        $vehicles = [
            // Makurdi HQ vehicles
            ['branch' => 'Makurdi Central', 'plate' => 'BNS-001-AA', 'name' => 'BenueLinks Coaster 1', 'type' => 'luxury_coach', 'capacity' => 45, 'color' => 'Green/Gold', 'model' => 'Toyota Coaster', 'year' => 2022],
            ['branch' => 'Makurdi Central', 'plate' => 'BNS-002-AA', 'name' => 'BenueLinks Coaster 2', 'type' => 'luxury_coach', 'capacity' => 45, 'color' => 'Green/Gold', 'model' => 'Toyota Coaster', 'year' => 2022],
            ['branch' => 'Makurdi Central', 'plate' => 'BNS-003-AA', 'name' => 'BenueLinks Bus 1',    'type' => 'standard_bus',  'capacity' => 33, 'color' => 'Green/White', 'model' => 'Hino Bus', 'year' => 2021],
            ['branch' => 'Makurdi Central', 'plate' => 'BNS-004-AA', 'name' => 'BenueLinks Hiace 1', 'type' => 'minibus',       'capacity' => 18, 'color' => 'Green/White', 'model' => 'Toyota Hiace', 'year' => 2023],
            ['branch' => 'Makurdi Central', 'plate' => 'BNS-005-AA', 'name' => 'BenueLinks SUV 1',   'type' => 'suv',           'capacity' => 6,  'color' => 'Black', 'model' => 'Toyota Prado', 'year' => 2023],

            // Abuja vehicles
            ['branch' => 'Abuja Terminal', 'plate' => 'ABJ-001-AA', 'name' => 'BenueLinks Coaster 3', 'type' => 'luxury_coach', 'capacity' => 45, 'color' => 'Green/Gold', 'model' => 'Toyota Coaster', 'year' => 2022],
            ['branch' => 'Abuja Terminal', 'plate' => 'ABJ-002-AA', 'name' => 'BenueLinks Bus 2',     'type' => 'standard_bus',  'capacity' => 33, 'color' => 'Green/White', 'model' => 'Hino Bus', 'year' => 2021],
            ['branch' => 'Abuja Terminal', 'plate' => 'ABJ-003-AA', 'name' => 'BenueLinks Hiace 2',  'type' => 'minibus',       'capacity' => 18, 'color' => 'Green/White', 'model' => 'Toyota Hiace', 'year' => 2023],

            // Lagos vehicles
            ['branch' => 'Lagos Branch', 'plate' => 'LGS-001-AA', 'name' => 'BenueLinks Coaster 4', 'type' => 'luxury_coach', 'capacity' => 45, 'color' => 'Green/Gold', 'model' => 'Toyota Coaster', 'year' => 2022],
            ['branch' => 'Lagos Branch', 'plate' => 'LGS-002-AA', 'name' => 'BenueLinks Bus 3',     'type' => 'standard_bus',  'capacity' => 33, 'color' => 'Green/White', 'model' => 'Hino Bus', 'year' => 2021],

            // Enugu vehicles
            ['branch' => 'Enugu Terminal', 'plate' => 'ENU-001-AA', 'name' => 'BenueLinks Bus 4',    'type' => 'standard_bus', 'capacity' => 33, 'color' => 'Green/White', 'model' => 'Hino Bus', 'year' => 2021],
            ['branch' => 'Enugu Terminal', 'plate' => 'ENU-002-AA', 'name' => 'BenueLinks Hiace 3',  'type' => 'minibus',      'capacity' => 18, 'color' => 'Green/White', 'model' => 'Toyota Hiace', 'year' => 2023],

            // Gboko vehicles
            ['branch' => 'Gboko Branch', 'plate' => 'GBK-001-AA', 'name' => 'BenueLinks Hiace 4', 'type' => 'minibus', 'capacity' => 18, 'color' => 'Green/White', 'model' => 'Toyota Hiace', 'year' => 2022],
            ['branch' => 'Gboko Branch', 'plate' => 'GBK-002-AA', 'name' => 'BenueLinks Saloon 1', 'type' => 'saloon', 'capacity' => 4,  'color' => 'Green', 'model' => 'Toyota Camry', 'year' => 2022],

            // Otukpo vehicles
            ['branch' => 'Otukpo Branch', 'plate' => 'OTK-001-AA', 'name' => 'BenueLinks Hiace 5', 'type' => 'minibus', 'capacity' => 18, 'color' => 'Green/White', 'model' => 'Toyota Hiace', 'year' => 2022],
            ['branch' => 'Otukpo Branch', 'plate' => 'OTK-002-AA', 'name' => 'BenueLinks Saloon 2', 'type' => 'saloon', 'capacity' => 4,  'color' => 'Green', 'model' => 'Toyota Camry', 'year' => 2021],
        ];

        foreach ($vehicles as $v) {
            $branch = $branches->firstWhere('name', $v['branch']);
            if ($branch) {
                Vehicle::create([
                    'branch_id'    => $branch->id,
                    'plate_number' => $v['plate'],
                    'name'         => $v['name'],
                    'type'         => $v['type'],
                    'capacity'     => $v['capacity'],
                    'color'        => $v['color'],
                    'model'        => $v['model'],
                    'year'         => $v['year'],
                    'status'       => 'available',
                    'is_active'    => true,
                ]);
            }
        }
    }
}