<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Route;
use Illuminate\Database\Seeder;

class RouteSeeder extends Seeder
{
    public function run(): void
    {
        $makurdi = Branch::where('name', 'Makurdi Central')->first();
        $abuja   = Branch::where('name', 'Abuja Terminal')->first();
        $lagos   = Branch::where('name', 'Lagos Branch')->first();
        $enugu   = Branch::where('name', 'Enugu Terminal')->first();
        $gboko   = Branch::where('name', 'Gboko Branch')->first();
        $otukpo  = Branch::where('name', 'Otukpo Branch')->first();

        $routes = [
            // Inter-State Routes
            [
                'name'                   => 'Makurdi - Abuja',
                'origin'                 => 'Makurdi',
                'destination'            => 'Abuja',
                'origin_branch_id'       => $makurdi->id,
                'destination_branch_id'  => $abuja->id,
                'type'                   => 'inter_state',
                'base_fare'              => 8500.00,
                'estimated_duration'     => 270,
                'distance_km'            => 245.00,
                'is_active'              => true,
            ],
            [
                'name'                   => 'Abuja - Makurdi',
                'origin'                 => 'Abuja',
                'destination'            => 'Makurdi',
                'origin_branch_id'       => $abuja->id,
                'destination_branch_id'  => $makurdi->id,
                'type'                   => 'inter_state',
                'base_fare'              => 8500.00,
                'estimated_duration'     => 270,
                'distance_km'            => 245.00,
                'is_active'              => true,
            ],
            [
                'name'                   => 'Makurdi - Lagos',
                'origin'                 => 'Makurdi',
                'destination'            => 'Lagos',
                'origin_branch_id'       => $makurdi->id,
                'destination_branch_id'  => $lagos->id,
                'type'                   => 'inter_state',
                'base_fare'              => 14000.00,
                'estimated_duration'     => 660,
                'distance_km'            => 720.00,
                'is_active'              => true,
            ],
            [
                'name'                   => 'Lagos - Makurdi',
                'origin'                 => 'Lagos',
                'destination'            => 'Makurdi',
                'origin_branch_id'       => $lagos->id,
                'destination_branch_id'  => $makurdi->id,
                'type'                   => 'inter_state',
                'base_fare'              => 14000.00,
                'estimated_duration'     => 660,
                'distance_km'            => 720.00,
                'is_active'              => true,
            ],
            [
                'name'                   => 'Makurdi - Enugu',
                'origin'                 => 'Makurdi',
                'destination'            => 'Enugu',
                'origin_branch_id'       => $makurdi->id,
                'destination_branch_id'  => $enugu->id,
                'type'                   => 'inter_state',
                'base_fare'              => 6500.00,
                'estimated_duration'     => 330,
                'distance_km'            => 310.00,
                'is_active'              => true,
            ],
            // Intra-State Routes
            [
                'name'                   => 'Makurdi - Gboko',
                'origin'                 => 'Makurdi',
                'destination'            => 'Gboko',
                'origin_branch_id'       => $makurdi->id,
                'destination_branch_id'  => $gboko->id,
                'type'                   => 'intra_state',
                'base_fare'              => 1800.00,
                'estimated_duration'     => 90,
                'distance_km'            => 75.00,
                'is_active'              => true,
            ],
            [
                'name'                   => 'Gboko - Makurdi',
                'origin'                 => 'Gboko',
                'destination'            => 'Makurdi',
                'origin_branch_id'       => $gboko->id,
                'destination_branch_id'  => $makurdi->id,
                'type'                   => 'intra_state',
                'base_fare'              => 1800.00,
                'estimated_duration'     => 90,
                'distance_km'            => 75.00,
                'is_active'              => true,
            ],
            [
                'name'                   => 'Makurdi - Otukpo',
                'origin'                 => 'Makurdi',
                'destination'            => 'Otukpo',
                'origin_branch_id'       => $makurdi->id,
                'destination_branch_id'  => $otukpo->id,
                'type'                   => 'intra_state',
                'base_fare'              => 2200.00,
                'estimated_duration'     => 120,
                'distance_km'            => 98.00,
                'is_active'              => true,
            ],
        ];

        foreach ($routes as $route) {
            Route::create($route);
        }
    }
}