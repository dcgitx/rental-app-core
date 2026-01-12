<?php

namespace Database\Seeders;

use App\Models\UserLanguage;
use Illuminate\Database\Seeder;

class UserLanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $languages = [
            [
                'language' => 'English',
                'locale' => 'en',
                'is_active' => true,
            ],
            [
                'language' => 'Dutch',
                'locale' => 'nl',
                'is_active' => true,
            ],
            [
                'language' => 'German',
                'locale' => 'de',
                'is_active' => true,
            ],

            [
                'language' => 'Spanish',
                'locale' => 'es',
                'is_active' => true,
            ],
            [
                'language' => 'French',
                'locale' => 'fr',
                'is_active' => true,
            ],
        ];

        foreach ($languages as $language) {
            UserLanguage::firstOrCreate($language);
        }
    }
}
