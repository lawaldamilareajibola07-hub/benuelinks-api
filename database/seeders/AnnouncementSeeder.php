<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'super_admin')->first();

        $announcements = [
            [
                'title'      => 'New Lagos Night Bus Service',
                'body'       => 'BenueLinks is pleased to announce a new night bus service on the Makurdi-Lagos route departing daily at 10:00 PM. Book your seat today!',
                'audience'   => 'all',
                'is_active'  => true,
                'expires_at' => now()->addMonths(3),
            ],
            [
                'title'      => 'Abuja Terminal Hours Extended',
                'body'       => 'From July 2025, the Abuja Terminal will now operate until 9:00 PM to serve more passengers. We appreciate your continued patronage.',
                'audience'   => 'all',
                'is_active'  => true,
                'expires_at' => now()->addMonths(6),
            ],
            [
                'title'      => 'July Promo — 10% Off Makurdi-Enugu Route',
                'body'       => 'Enjoy 10% discount on all Makurdi to Enugu bookings made before July 31st 2025. Use promo code: ENUPROMO10 at checkout.',
                'audience'   => 'passengers',
                'is_active'  => true,
                'expires_at' => now()->addMonths(2),
            ],
            [
                'title'      => 'Driver Safety Training — August 2025',
                'body'       => 'All BenueLinks drivers are required to attend the mandatory safety training scheduled for August 10-12, 2025 at Makurdi HQ.',
                'audience'   => 'drivers',
                'is_active'  => true,
                'expires_at' => now()->addMonths(4),
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::create([
                ...$announcement,
                'created_by' => $admin->id,
            ]);
        }
    }
}