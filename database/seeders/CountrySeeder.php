<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = [
            [
                'iso_2_name' => 'BE',
                'iso_3_name' => 'BEL',
                'name' => 'Belgium',
                'dialling_code' => '+32',
                'vat_required' => true,
                'is_active' => true,
                'vat_rate' => 21,
            ],
            [
                'iso_2_name' => 'NL',
                'iso_3_name' => 'NLD',
                'name' => 'Netherlands',
                'dialling_code' => '+32',
                'vat_required' => true,
                'is_active' => true,
                'vat_rate' => 21,
            ],
            [
                'iso_2_name' => 'DE',
                'iso_3_name' => 'DEU',
                'name' => 'Germany',
                'dialling_code' => '+49',
                'vat_required' => true,
                'is_active' => true,
                'vat_rate' => 19,
            ],

            [
                'iso_2_name' => 'ES',
                'iso_3_name' => 'ESP',
                'name' => 'Spain',
                'dialling_code' => '+34',
                'vat_required' => true,
                'is_active' => true,
                'vat_rate' => 21,
            ],
            [
                'iso_2_name' => 'FR',
                'iso_3_name' => 'FRA',
                'name' => 'France',
                'dialling_code' => '+33',
                'vat_required' => true,
                'is_active' => true,
                'vat_rate' => 20,
            ],
        ];

        foreach ($countries as $country) {
            Country::firstOrCreate($country);
        }
    }
}
