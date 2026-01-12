<?php

namespace Database\Seeders;

use App\Models\CurrencyMaster;
use Illuminate\Database\Seeder;

class CurrencyMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CurrencyMaster::firstOrCreate([
            'currency' => 'EUR',
            'currency_symbol' => '&#8364;',
            'is_active' => true,
        ]);
        CurrencyMaster::firstOrCreate([
            'currency' => 'GBP',
            'currency_symbol' => '&#163;',
            'is_active' => false,
        ]);
        CurrencyMaster::firstOrCreate([
            'currency' => 'USD',
            'currency_symbol' => '&#36;',
            'is_active' => false,
        ]);
    }
}
