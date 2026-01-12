<?php

namespace Database\Seeders;

use App\Models\SocialMedia;
use Illuminate\Database\Seeder;

class SocialMediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Instagram',
            ],
            [
                'name' => 'Facebook',
            ],
            [
                'name' => 'X',
            ],
        ];

        foreach ($accounts as $account) {
            SocialMedia::firstOrCreate($account);
        }
    }
}
