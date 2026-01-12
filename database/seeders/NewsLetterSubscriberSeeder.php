<?php

namespace Database\Seeders;

use App\Models\NewsLetterSubscriber;
use Illuminate\Database\Seeder;

class NewsLetterSubscriberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        NewsLetterSubscriber::factory(10)->create();
    }
}
