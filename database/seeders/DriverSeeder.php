<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Database\Seeder;

class DriverSeeder extends Seeder
{
    public function run(): void
    {
        $driverUsers = User::where('role', 'driver')->get();
        $makurdi     = Branch::where('name', 'Makurdi Central')->first();

        $drivers = [
            [
                'license_number' => 'LIC-BN-2024-001',
                'license_expiry' => '2027-12-31',
                'nin'            => '12345678901',
                'guarantor_name' => 'Paul Iorliam',
                'guarantor_phone'=> '08011111111',
            ],
            [
                'license_number' => 'LIC-BN-2024-002',
                'license_expiry' => '2026-06-30',
                'nin'            => '98765432109',
                'guarantor_name' => 'Mark Tyav',
                'guarantor_phone'=> '08022222222',
            ],
            [
                'license_number' => 'LIC-BN-2024-003',
                'license_expiry' => '2028-03-15',
                'nin'            => '45678901234',
                'guarantor_name' => 'John Kaa',
                'guarantor_phone'=> '08033333333',
            ],
        ];

        foreach ($driverUsers as $index => $user) {
            if (isset($drivers[$index])) {
                Driver::create([
                    'user_id'         => $user->id,
                    'branch_id'       => $makurdi->id,
                    'license_number'  => $drivers[$index]['license_number'],
                    'license_expiry'  => $drivers[$index]['license_expiry'],
                    'nin'             => $drivers[$index]['nin'],
                    'guarantor_name'  => $drivers[$index]['guarantor_name'],
                    'guarantor_phone' => $drivers[$index]['guarantor_phone'],
                    'status'          => 'available',
                    'total_trips'     => rand(10, 100),
                    'rating'          => rand(40, 50) / 10,
                ]);

                $user->update(['branch_id' => $makurdi->id]);
            }
        }
    }
}