<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Driver;
use App\Models\Route;
use App\Models\Seat;
use App\Models\Trip;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TripSeeder extends Seeder
{
    public function run(): void
    {
        $makurdi  = Branch::where('name', 'Makurdi Central')->first();
        $abuja    = Branch::where('name', 'Abuja Terminal')->first();
        $lagos    = Branch::where('name', 'Lagos Branch')->first();

        $mkdAbjRoute = Route::where('name', 'Makurdi - Abuja')->first();
        $mkdLosRoute = Route::where('name', 'Makurdi - Lagos')->first();
        $abjMkdRoute = Route::where('name', 'Abuja - Makurdi')->first();
        $mkdGbkRoute = Route::where('name', 'Makurdi - Gboko')->first();

        $coach1  = Vehicle::where('plate_number', 'BNS-001-AA')->first();
        $coach2  = Vehicle::where('plate_number', 'BNS-002-AA')->first();
        $bus1    = Vehicle::where('plate_number', 'BNS-003-AA')->first();
        $hiace1  = Vehicle::where('plate_number', 'BNS-004-AA')->first();
        $abjCoach= Vehicle::where('plate_number', 'ABJ-001-AA')->first();

        $driver1 = Driver::first();
        $driver2 = Driver::skip(1)->first();
        $driver3 = Driver::skip(2)->first();

        $trips = [
            [
                'route_id'       => $mkdAbjRoute->id,
                'vehicle_id'     => $coach1->id,
                'driver_id'      => $driver1->id,
                'branch_id'      => $makurdi->id,
                'departure_time' => now()->addDays(1)->setTime(6, 0),
                'fare'           => 8500.00,
                'total_seats'    => 45,
            ],
            [
                'route_id'       => $mkdAbjRoute->id,
                'vehicle_id'     => $coach2->id,
                'driver_id'      => $driver2->id,
                'branch_id'      => $makurdi->id,
                'departure_time' => now()->addDays(1)->setTime(10, 0),
                'fare'           => 5500.00,
                'total_seats'    => 33,
            ],
            [
                'route_id'       => $mkdLosRoute->id,
                'vehicle_id'     => $bus1->id,
                'driver_id'      => $driver3->id,
                'branch_id'      => $makurdi->id,
                'departure_time' => now()->addDays(1)->setTime(6, 0),
                'fare'           => 14000.00,
                'total_seats'    => 33,
            ],
            [
                'route_id'       => $abjMkdRoute->id,
                'vehicle_id'     => $abjCoach->id,
                'driver_id'      => $driver1->id,
                'branch_id'      => $abuja->id,
                'departure_time' => now()->addDays(1)->setTime(7, 0),
                'fare'           => 8500.00,
                'total_seats'    => 45,
            ],
            [
                'route_id'       => $mkdGbkRoute->id,
                'vehicle_id'     => $hiace1->id,
                'driver_id'      => $driver2->id,
                'branch_id'      => $makurdi->id,
                'departure_time' => now()->addDays(1)->setTime(8, 0),
                'fare'           => 1800.00,
                'total_seats'    => 18,
            ],
        ];

        foreach ($trips as $tripData) {
            $trip = Trip::create([
                ...$tripData,
                'trip_code'       => 'BNL-' . strtoupper(Str::random(8)),
                'available_seats' => $tripData['total_seats'],
                'status'          => 'scheduled',
            ]);

            // Generate seats
            for ($i = 1; $i <= $tripData['total_seats']; $i++) {
                Seat::create([
                    'trip_id'     => $trip->id,
                    'seat_number' => $i,
                    'status'      => 'available',
                ]);
            }
        }
    }
}