<?php

namespace Database\Seeders;

use App\Models\RentalCategory;
use Illuminate\Database\Seeder;

class RentalCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RentalCategory::firstOrCreate([
            'rental_type_id' => 1,
            'category' => 'Flat/Apartment',
            'sequence' => 1,
            'slug' => 'flat-apartment',
            'cover_image' => 'https://cdn.rent-locally.com/rental_category_cover_images_local/1.webp',
            'alt_cover_image' => 'apartments',
        ]);
        RentalCategory::firstOrCreate([
            'rental_type_id' => 1,
            'category' => 'House',
            'sequence' => 2,
            'slug' => 'house',
            'cover_image' => 'https://cdn.rent-locally.com/rental_category_cover_images_local/2.webp',
            'alt_cover_image' => 'house',
        ]);
        RentalCategory::firstOrCreate([
            'rental_type_id' => 1,
            'category' => 'Garage',
            'sequence' => 3,
            'slug' => 'garage',
            'cover_image' => 'https://cdn.rent-locally.com/rental_category_cover_images_local/22.webp',
            'alt_cover_image' => 'garage',
        ]);
        RentalCategory::firstOrCreate([
            'rental_type_id' => 1,
            'category' => 'Parking Space',
            'sequence' => 4,
            'slug' => 'parking-space',
            'cover_image' => 'https://cdn.rent-locally.com/rental_category_cover_images_local/4.webp',
            'alt_cover_image' => 'parking-space',
        ]);
        RentalCategory::firstOrCreate([
            'rental_type_id' => 1,
            'category' => 'EV Charging Space',
            'sequence' => 5,
            'slug' => 'ev-charging-space',
            'cover_image' => 'https://cdn.rent-locally.com/rental_category_cover_images_local/5.webp',
            'alt_cover_image' => 'ev-charging-space',
        ]);
        RentalCategory::firstOrCreate([
            'rental_type_id' => 1,
            'category' => 'Yard',
            'sequence' => 6,
            'slug' => 'yard',
            'cover_image' => 'https://cdn.rent-locally.com/rental_category_cover_images_local/6.webp',
            'alt_cover_image' => 'yard',
        ]);
        RentalCategory::firstOrCreate([
            'rental_type_id' => 1,
            'category' => 'Field',
            'sequence' => 7,
            'slug' => 'field',
            'cover_image' => 'https://cdn.rent-locally.com/rental_category_cover_images_local/7.webp',
            'alt_cover_image' => 'field',
        ]);
        RentalCategory::firstOrCreate([
            'rental_type_id' => 1,
            'category' => 'Market Pitch',
            'sequence' => 8,
            'slug' => 'market-pitch',
            'cover_image' => 'https://cdn.rent-locally.com/rental_category_cover_images_local/8.webp',
            'alt_cover_image' => 'market-pitch',
        ]);
        RentalCategory::firstOrCreate([
            'rental_type_id' => 2,
            'category' => 'Construction & DIY',
            'sequence' => 9,
            'slug' => 'construction-and-diy',
            'cover_image' => 'https://cdn.rent-locally.com/rental_category_cover_images_local/10.webp',
            'alt_cover_image' => 'construction-and-diy',
        ]);
        RentalCategory::firstOrCreate([
            'rental_type_id' => 2,
            'category' => 'Auto Repair',
            'sequence' => 10,
            'slug' => 'auto-repair',
            'cover_image' => 'https://cdn.rent-locally.com/rental_category_cover_images_local/10.webp',
            'alt_cover_image' => 'auto-repair',
        ]);
        RentalCategory::firstOrCreate([
            'rental_type_id' => 2,
            'category' => 'Gardening',
            'sequence' => 11,
            'slug' => 'gardening',
            'cover_image' => 'https://cdn.rent-locally.com/rental_category_cover_images_local/11_1747513014.webp',
            'alt_cover_image' => 'gardening',
        ]);
        RentalCategory::firstOrCreate([
            'rental_type_id' => 2,
            'category' => 'Baby',
            'sequence' => 12,
            'slug' => 'baby',
            'cover_image' => 'https://cdn.rent-locally.com/rental_category_cover_images_local/12_1747512845.webp',
            'alt_cover_image' => 'baby',
        ]);
        RentalCategory::firstOrCreate([
            'rental_type_id' => 2,
            'category' => 'Clothing',
            'sequence' => 13,
            'slug' => 'clothing',
            'cover_image' => 'https://cdn.rent-locally.com/rental_category_cover_images_local/13.webp',
            'alt_cover_image' => 'clothing',
        ]);
    }
}
