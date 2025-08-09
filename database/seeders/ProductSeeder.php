<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('products')->insert([
            [
                'name' => 'iPhone 15 Pro',
                'slug' => Str::slug('iPhone 15 Pro'),
                'quantity' => 50,
                'short_description' => 'Latest iPhone model with A17 chip.',
                'long_description' => 'The iPhone 15 Pro comes with a titanium frame, A17 chip, and improved camera.',
                'price' => 1400,
                'sale_price' => 1299,
                'status' => 1,
                'brand_id' => 1,
                'category_id' => 1,
                'subcategory_id' => 1,
                'childcategory_id' => 1,
                'featured_image' => 'products/feature/iphone15pro.jpg',
                'galleryimage' => json_encode([
                    'products/gallery/iphone15pro_1.jpg',
                    'products/gallery/iphone15pro_2.jpg',
                    'products/gallery/iphone15pro_3.jpg'
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Samsung Galaxy S24 Ultra',
                'slug' => Str::slug('Samsung Galaxy S24 Ultra'),
                'quantity' => 80,
                'short_description' => 'Samsung’s most powerful phone yet.',
                'long_description' => 'S24 Ultra includes a 200MP camera, S-Pen, and a huge AMOLED display.',
                'price' => 1300,
                'sale_price' => 1150,
                'status' => 1,
                'brand_id' => 2,
                'category_id' => 1,
                'subcategory_id' => 1,
                'childcategory_id' => 2,
                'feature_image' => 'products/feature/galaxys24ultra.jpg',
                'gallery_image' => json_encode([
                    'products/gallery/galaxy1.jpg',
                    'products/gallery/galaxy2.jpg',
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'OPPO',
                'slug' => Str::slug('oppo'),
                'quantity' => 80,
                'short_description' => 'Samsung most powerful phone yet.',
                'long_description' => 'S24 Ultra includes a 200MP camera, S-Pen, and a huge AMOLED display.',
                'price' => 1300,
                'sale_price' => 1150,
                'status' => 1,
                'brand_id' => 2,
                'category_id' => 1,
                'subcategory_id' => 1,
                'childcategory_id' => 2,
                'feature_image' => 'products/feature/galaxys24ultra.jpg',
                'gallery_image' => json_encode([
                    'products/gallery/galaxy1.jpg',
                    'products/gallery/galaxy2.jpg',
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);


    }
}
