<?php

namespace Database\Seeders;

use App\Models\RentalType;
use Illuminate\Database\Seeder;

class RentalTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RentalType::firstOrCreate([
            'type' => 'Property or Space',
            'sequence' => 1,
        ]);
        RentalType::firstOrCreate([
            'type' => 'Physical Item',
            'sequence' => 2,
        ]);
        RentalType::firstOrCreate([
            'type' => 'Vehicle',
            'sequence' => 3,
        ]);
    }
}
