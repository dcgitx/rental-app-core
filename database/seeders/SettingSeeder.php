<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'setting' => 'Platform_fee',
                'description' => 'Renter Platform fee %',
                'value' => '25',
                'created_by' => 'SYSTEM SEED',
                'updated_by' => 'SYSTEM SEED',
            ],
            [
                'setting' => 'Lister_fee',
                'description' => 'Lister Platform fee %',
                'value' => '25',
                'created_by' => 'SYSTEM SEED',
                'updated_by' => 'SYSTEM SEED',
            ],
            [
                'setting' => 'Item_review',
                'description' => '% Change of new item manual review',
                'value' => '10',
                'created_by' => 'SYSTEM SEED',
                'updated_by' => 'SYSTEM SEED',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate($setting);
        }
    }
}
