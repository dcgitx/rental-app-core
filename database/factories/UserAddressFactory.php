<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserAddress>
 */
class UserAddressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'address_name' => 'Home',
            'street' => fake()->address(),
            'number' => 1,
            'city' => fake()->city(),
            'region' => 'test region',
            'country_id' => \App\Models\Country::first()?->id ?? 1,
            'zip' => 9999,
        ];
    }
}
