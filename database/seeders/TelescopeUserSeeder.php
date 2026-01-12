<?php

namespace Database\Seeders;

use App\Models\TelescopeUser;
use Illuminate\Database\Seeder;

class TelescopeUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TelescopeUser::firstOrCreate([
            'email' => 'admin@rent-locally.com',
            'is_active' => true,
        ]);
        TelescopeUser::firstOrCreate([
            'email' => 'saif.alattar@rent-locally.com',
            'is_active' => true,
        ]);
        TelescopeUser::firstOrCreate([
            'email' => 'dean.cox@rent-locally.com',
            'is_active' => true,
        ]);
    }
}
