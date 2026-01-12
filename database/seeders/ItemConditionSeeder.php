<?php

namespace Database\Seeders;

use App\Models\ItemCondition;
use Illuminate\Database\Seeder;

class ItemConditionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $conditions = [
            [
                'name' => 'New',
                'description' => 'Item is in brand new condition as if it\'s never been used',
                'is_active' => true,
            ],
            [
                'name' => 'Used',
                'description' => 'A used Item with some wear and tear',
                'is_active' => true,
            ],
            [
                'name' => 'Used with Damage',
                'description' => 'A used item with some damage but still in working order',
                'is_active' => true,
            ],
        ];

        foreach ($conditions as $condition) {
            ItemCondition::firstOrCreate($condition);
        }
    }
}
