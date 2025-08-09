<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ChildCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {


        DB::table('child_categories')->insert([
            [
                'category_id' => 1,
                'subcategory_id' => 1,
                'child_cat_name' => 'Smartphones',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'subcategory_id' => 1,
                'child_cat_name' => 'Feature Phones',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'subcategory_id' => 2,
                'child_cat_name' => 'Gaming Laptops',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2,
                'subcategory_id' => 3,
                'child_cat_name' => 'T-Shirts',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);



    }
}
