<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $data = [
            [
                'name' =>'Fresh Meat',
                'slug' =>'fresh-meat',
                'description' =>'Category Description',
            ],
            [
                'name' =>'Vegetables',
                'slug' =>'vegetables',
                'description' =>'Category Description',
            ],
            [
                'name' =>'Fruit And Nut Gifts',
                'slug' =>'fruit-and-nut-gifts',
                'description' =>'Category Description',
            ],
            [
                'name' =>'Fresh Berries',
                'slug' =>'fresh-berries',
                'description' =>'Category Description',
            ],
            [
                'name' =>'Ocean Foods',
                'slug' =>'ocean-foods',
                'description' =>'Category Description',
            ],
            [
                'name' =>'Electronics',
                'slug' =>'electronics',
                'description' =>'Category Description',
            ],
            [
                'name' =>'Home And Kitchen',
                'slug' =>'home-and-kitchen',
                'description' =>'Category Description',
            ],
            [
                'name' =>'Jewelry And Watches',
                'slug' =>'jewelry-and-watches',
                'description' =>'Category Description',
            ],
            [
                'name' =>'Food And Beverages',
                'slug' =>'food-and-beverages',
                'description' =>'Category Description',
            ],
        ];
        DB::table('categories')->insert($data);



    }
}
