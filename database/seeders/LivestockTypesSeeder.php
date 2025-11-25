<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LivestockType;

class LivestockTypesSeeder extends Seeder
{
    public function run(): void
    {
        LivestockType::insert([
            ['name' => 'Cow', 'code' => 'cow'],
            ['name' => 'Goat', 'code' => 'goat'],
            ['name' => 'Buffalo', 'code' => 'buffalo'],
        ]);
    }
}
