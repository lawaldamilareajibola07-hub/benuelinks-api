<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $managers = User::where('role', 'branch_manager')->get();

        $branches = [
            [
                'name'         => 'Makurdi Central',
                'state'        => 'Benue',
                'city'         => 'Makurdi',
                'address'      => 'No. 1 Gboko Road, Makurdi, Benue State',
                'phone'        => '08098765432',
                'email'        => 'makurdi@benuelinks.ng',
                'opening_time' => '05:00',
                'closing_time' => '20:00',
                'latitude'     => 7.7337,
                'longitude'    => 8.5227,
                'is_active'    => true,
            ],
            [
                'name'         => 'Abuja Terminal',
                'state'        => 'FCT',
                'city'         => 'Abuja',
                'address'      => 'No. 15 Area 1, Garki, Abuja FCT',
                'phone'        => '08022334455',
                'email'        => 'abuja@benuelinks.ng',
                'opening_time' => '05:00',
                'closing_time' => '20:00',
                'latitude'     => 9.0579,
                'longitude'    => 7.4951,
                'is_active'    => true,
            ],
            [
                'name'         => 'Lagos Branch',
                'state'        => 'Lagos',
                'city'         => 'Lagos',
                'address'      => 'No. 22 Ojota Bus Terminal, Lagos State',
                'phone'        => '08033445566',
                'email'        => 'lagos@benuelinks.ng',
                'opening_time' => '05:00',
                'closing_time' => '19:00',
                'latitude'     => 6.5244,
                'longitude'    => 3.3792,
                'is_active'    => true,
            ],
            [
                'name'         => 'Enugu Terminal',
                'state'        => 'Enugu',
                'city'         => 'Enugu',
                'address'      => 'No. 8 Ogui Road, Enugu State',
                'phone'        => '08044556677',
                'email'        => 'enugu@benuelinks.ng',
                'opening_time' => '06:00',
                'closing_time' => '19:00',
                'latitude'     => 6.4527,
                'longitude'    => 7.5108,
                'is_active'    => true,
            ],
            [
                'name'         => 'Gboko Branch',
                'state'        => 'Benue',
                'city'         => 'Gboko',
                'address'      => 'No. 5 Market Road, Gboko, Benue State',
                'phone'        => '08055667788',
                'email'        => 'gboko@benuelinks.ng',
                'opening_time' => '05:00',
                'closing_time' => '20:00',
                'latitude'     => 7.3228,
                'longitude'    => 8.9455,
                'is_active'    => true,
            ],
            [
                'name'         => 'Otukpo Branch',
                'state'        => 'Benue',
                'city'         => 'Otukpo',
                'address'      => 'No. 3 Adoka Road, Otukpo, Benue State',
                'phone'        => '08066778899',
                'email'        => 'otukpo@benuelinks.ng',
                'opening_time' => '06:00',
                'closing_time' => '19:00',
                'latitude'     => 7.1876,
                'longitude'    => 8.1274,
                'is_active'    => true,
            ],
        ];

        foreach ($branches as $index => $branchData) {
            $branch = Branch::create($branchData);

            // Assign manager
            if (isset($managers[$index])) {
                $branch->update(['manager_id' => $managers[$index]->id]);
                $managers[$index]->update(['branch_id' => $branch->id]);
            }
        }
    }
}