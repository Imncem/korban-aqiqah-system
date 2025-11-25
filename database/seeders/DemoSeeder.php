<?php

namespace Database\Seeders;

use App\Models\Animal;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Create a demo organization (masjid)
        $org = Organization::create([
            'name'          => 'Masjid Contoh Al-Iman',
            'type'          => 'masjid',
            'address'       => 'Bandar UTM',
            'contact_name'  => 'Ustaz Rahman',
            'contact_phone' => '012-3456789',
        ]);

        // 2) Create a PIC user for this masjid
        User::updateOrCreate(
            ['email' => 'pic@masjid.test'],
            [
                'name'            => 'PIC Masjid',
                'password'        => Hash::make('password'), // login: pic@masjid.test / password
                'organization_id' => $org->id,
                'role'            => 'owner',
            ]
        );

        // 3) Create 3 Korban cows
        $cows = [
            ['tag_label' => 'Lembu 1', 'weight_kg' => 250],
            ['tag_label' => 'Lembu 2', 'weight_kg' => 230],
            ['tag_label' => 'Lembu 3', 'weight_kg' => 260],
        ];

        foreach ($cows as $cow) {
            Animal::create([
                'organization_id' => $org->id,
                'ibadah_type'     => 'korban',
                'type'            => 'cow',
                'tag_label'       => $cow['tag_label'],
                'weight_kg'       => $cow['weight_kg'],
                'age_months'      => 36,
                'total_slots'     => 7,
                'price_full'      => 490000, // RM 4,900.00 in sen
                'price_per_slot'  => 70000,  // RM 700.00 in sen
                'status'          => 'open',
            ]);
        }
    }
}
