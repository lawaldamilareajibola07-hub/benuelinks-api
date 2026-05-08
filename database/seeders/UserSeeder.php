<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles first
\Spatie\Permission\Models\Role::create(['name' => 'super_admin', 'guard_name' => 'sanctum']);
\Spatie\Permission\Models\Role::create(['name' => 'branch_manager', 'guard_name' => 'sanctum']);
\Spatie\Permission\Models\Role::create(['name' => 'driver', 'guard_name' => 'sanctum']);
\Spatie\Permission\Models\Role::create(['name' => 'passenger', 'guard_name' => 'sanctum']);
        // Super Admin
        User::create([
            'name'      => 'BenueLinks Admin',
            'email'     => 'admin@benuelinks.ng',
            'phone'     => '08000000001',
            'password'  => Hash::make('password123'),
            'role'      => 'super_admin',
            'is_active' => true,
        ]);

        // Branch Managers
        User::create([
            'name'      => 'Emmanuel Ortom Agber',
            'email'     => 'makurdi@benuelinks.ng',
            'phone'     => '08098765432',
            'password'  => Hash::make('password123'),
            'role'      => 'branch_manager',
            'is_active' => true,
        ]);

        User::create([
            'name'      => 'Ngozi Adama Terzungwe',
            'email'     => 'abuja@benuelinks.ng',
            'phone'     => '08022334455',
            'password'  => Hash::make('password123'),
            'role'      => 'branch_manager',
            'is_active' => true,
        ]);

        User::create([
            'name'      => 'Terseer Daniel Ikyaave',
            'email'     => 'lagos@benuelinks.ng',
            'phone'     => '08033445566',
            'password'  => Hash::make('password123'),
            'role'      => 'branch_manager',
            'is_active' => true,
        ]);

        User::create([
            'name'      => 'Vivian Oche Ameh',
            'email'     => 'enugu@benuelinks.ng',
            'phone'     => '08044556677',
            'password'  => Hash::make('password123'),
            'role'      => 'branch_manager',
            'is_active' => true,
        ]);

        User::create([
            'name'      => 'Joseph Ahua Msugh',
            'email'     => 'gboko@benuelinks.ng',
            'phone'     => '08055667788',
            'password'  => Hash::make('password123'),
            'role'      => 'branch_manager',
            'is_active' => true,
        ]);

        User::create([
            'name'      => 'Comfort Ene Onah',
            'email'     => 'otukpo@benuelinks.ng',
            'phone'     => '08066778899',
            'password'  => Hash::make('password123'),
            'role'      => 'branch_manager',
            'is_active' => true,
        ]);

        // Drivers
        User::create([
            'name'      => 'James Terver Iorliam',
            'email'     => 'driver1@benuelinks.ng',
            'phone'     => '08077889900',
            'password'  => Hash::make('password123'),
            'role'      => 'driver',
            'is_active' => true,
        ]);

        User::create([
            'name'      => 'Daniel Aondona Tyav',
            'email'     => 'driver2@benuelinks.ng',
            'phone'     => '08088990011',
            'password'  => Hash::make('password123'),
            'role'      => 'driver',
            'is_active' => true,
        ]);

        User::create([
            'name'      => 'Peter Ushahemba Kaa',
            'email'     => 'driver3@benuelinks.ng',
            'phone'     => '08099001122',
            'password'  => Hash::make('password123'),
            'role'      => 'driver',
            'is_active' => true,
        ]);

        // Test Passenger
        User::create([
            'name'      => 'Test Passenger',
            'email'     => 'passenger@benuelinks.ng',
            'phone'     => '08011223344',
            'password'  => Hash::make('password123'),
            'role'      => 'passenger',
            'is_active' => true,
        ]);
    }
}