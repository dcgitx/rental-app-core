<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Country>
 */
class CountryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'iso_2_name' => 'BE',
            'iso_3_name' => 'BEL',
            'name' => 'Belgium',
            'dialling_code' => '+32',
            'vat_required' => true,
            'is_active' => true,
            'vat_rate' => 21,
        ];
    }
}
